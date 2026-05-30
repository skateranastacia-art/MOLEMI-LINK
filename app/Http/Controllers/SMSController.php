<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\ProduceListing;
use App\Models\User;
use App\Models\UserNotification;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SmsController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // SEND SMS USING AFRICA'S TALKING
    // ─────────────────────────────────────────────────────────────────
    private function sendSms(string $phone, string $message): void
    {
        try {

            $client = new Client([
                'verify' => false, // ONLY for local development
                'curl'   => [
                    CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2,
                ],
            ]);

            $response = $client->post(
                'https://api.sandbox.africastalking.com/version1/messaging',
                [
                    'headers' => [
                        'apiKey'       => env('AT_API_KEY'),
                        'Content-Type' => 'application/x-www-form-urlencoded',
                        'Accept'       => 'application/json',
                    ],

                    'form_params' => [
                        'username' => env('AT_USERNAME'),
                        'to'       => $phone,
                        'message'  => $message,
                    ],
                ]
            );

            Log::info("AT SMS sent to {$phone} | Status: " . $response->getStatusCode());

        } catch (\Exception $e) {

            Log::error("Africa's Talking SMS failed to {$phone}: " . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // MAIN ENTRY POINT
    // ─────────────────────────────────────────────────────────────────
   public function handle(Request $request)
{
    set_time_limit(60);

    $phone   = trim($request->input('from') ?? $request->input('phone', ''));
    $message = trim($request->input('text') ?? $request->input('message', ''));

    $upper = strtoupper($message);

    if (!$phone || !$message) {
        return response()->json(['error' => 'Missing phone or message.'], 400);
    }

    // REPLY FLOW
    if (str_starts_with($upper, 'REPLY ')) {
        return $this->handleFarmerReply($phone, $message);
    }

    // SELL FLOW
    if (str_starts_with($upper, 'SELL ')) {
        return $this->handleSell($phone, $message);
    }

    // UPDATE FLOW
    // UPDATE QUANTITY FLOW  ← now wired up
        if (str_starts_with($upper, 'UPDATE ')) {
            return $this->handleUpdate($phone, $message);
        }

    // LOGIN FLOW
    if (str_starts_with($upper, 'LOGIN')) {
        return $this->handleLogin($phone, $message);
    }

    // RESET PIN — Step 1: farmer sends RESETPIN
    if ($upper === 'RESETPIN') {
        return $this->initiateResetPin($phone);
    }

    // RESET PIN — Steps 2 & 3: farmer is mid-reset-session
    $farmerInReset = Farmer::where('phone', $phone)
        ->whereNotNull('reset_session')
        ->first();

    if ($farmerInReset) {
        if ($farmerInReset->reset_session === 'awaiting_omang') {
            return $this->handleResetOmang($phone, $message, $farmerInReset);
        }
        if ($farmerInReset->reset_session === 'awaiting_pin') {
            return $this->handleResetNewPin($phone, $message, $farmerInReset);
        }
    }

    // REGISTER FLOW (fallback)
    return $this->handleRegister($phone, $message, $upper);
}
private function handleUpdate(string $phone, string $message): \Illuminate\Http\JsonResponse
{
    // Must be a registered farmer
    $farmer = Farmer::where('phone', $phone)->whereNotNull('pin')->first();

    if (!$farmer) {
        $reply = "You must register first.\n\nSend REGISTER to begin.";
        $this->sendSms($phone, $reply);
        return response()->json(['error' => 'NOT_REGISTERED', 'response' => $reply]);
    }

    // Parse: UPDATE <crop> <quantity><unit>
    $pattern = '/^UPDATE\s+(\S+)\s+(\d+(?:\.\d+)?)(kg|g|tonnes?|bags?|crates?|bundles?)$/i';

    if (!preg_match($pattern, trim($message), $m)) {
        $reply = "Invalid format.\n\nUse: UPDATE [crop] [new qty][unit]\n\nExample: UPDATE Maize 60kg\n\nTo see your listings send MYLISTINGS";
        $this->sendSms($phone, $reply);
        return response()->json(['error' => 'INVALID_UPDATE_FORMAT', 'response' => $reply]);
    }

    [, $crop, $newQty, $unit] = $m;

    // Find the most recent available listing for this crop by this farmer
    $listing = ProduceListing::where('farmer_phone', $phone)
        ->where('status', 'available')
        ->whereRaw('LOWER(crop) = ?', [strtolower($crop)])
        ->latest()
        ->first();

    if (!$listing) {
        $reply = "No active listing found for '{$crop}'.\n\nSend MYLISTINGS to see your active listings.";
        $this->sendSms($phone, $reply);
        return response()->json(['error' => 'LISTING_NOT_FOUND', 'response' => $reply]);
    }

    $oldQty      = $listing->quantity;
    $oldPrice    = $listing->price;
    $newQtyFloat = (float) $newQty;

    // Auto-mark as sold if quantity reaches zero
    if ($newQtyFloat <= 0) {
        $listing->status   = 'sold';
        $listing->quantity = 0;
        $listing->price    = 0;
        $listing->save();

        $reply = "✓ {$listing->crop} listing marked as SOLD.\n\nAll quantity has been sold. Listing removed from marketplace.\n\nTo list new produce:\nSELL [crop] [qty] [price]";
        $this->sendSms($phone, $reply);

        return response()->json([
            'success'  => true,
            'action'   => 'LISTING_SOLD',
            'response' => $reply,
        ]);
    }

    // ── Recalculate price proportionally ─────────────────────────
    // Formula: new_price = (new_qty / old_qty) * old_price
    // e.g. 100kg @ P200 → updated to 60kg → new price = P120
    $newPrice = $oldQty > 0
        ? round(($newQtyFloat / $oldQty) * $oldPrice, 2)
        : $oldPrice;

    // Save updated listing
    $listing->quantity = $newQtyFloat;
    $listing->unit     = strtolower($unit);
    $listing->price    = $newPrice;
    $listing->save();

    $soldQty   = $oldQty - $newQtyFloat;
    $soldQtyTx = $soldQty > 0 ? "\nSold: {$soldQty}{$unit}" : '';

    $reply = "✓ Listing updated!\n\n"
           . "Crop: {$listing->crop}\n"
           . "Previous: {$oldQty}{$unit} @ P{$oldPrice}\n"
           . "Remaining: {$newQtyFloat}{$unit} @ P{$newPrice}{$soldQtyTx}\n\n"
           . "Price adjusted automatically on Molemi-Link.";

    $this->sendSms($phone, $reply);

    return response()->json([
        'success'  => true,
        'action'   => 'LISTING_UPDATED',
        'response' => $reply,
        'listing'  => [
            'id'       => $listing->id,
            'crop'     => $listing->crop,
            'quantity' => $listing->quantity,
            'unit'     => $listing->unit,
            'price'    => $listing->price,
            'status'   => $listing->status,
        ],
    ]);
}
 

    // ─────────────────────────────────────────────────────────────────
    // SELL PRODUCE
    // ─────────────────────────────────────────────────────────────────
    private function handleSell(string $phone, string $message): \Illuminate\Http\JsonResponse
    {
        $farmer = Farmer::where('phone', $phone)
            ->whereNotNull('pin')
            ->first();

        if (!$farmer) {

            $reply = 'You must complete registration before listing produce.';

            $this->sendSms($phone, $reply);

            return response()->json([
                'error'    => 'NOT_REGISTERED',
                'response' => $reply,
            ]);
        }

        $pattern = '/^SELL\s+(\S+)\s+(\d+(?:\.\d+)?)(kg|g|tonnes?|bags?|crates?|bundles?)\s+P(\d+(?:\.\d+)?)$/i';

        if (!preg_match($pattern, trim($message), $matches)) {

            $reply = "Invalid format.\n\nUse: SELL Maize 100kg P20\nUnits: kg, g, tonnes, bags, crates, bundles";

            $this->sendSms($phone, $reply);

            return response()->json([
                'error'    => 'INVALID_FORMAT',
                'response' => $reply,
            ]);
        }

        [, $crop, $quantity, $unit, $price] = $matches;

        ProduceListing::create([
            'farmer_phone' => $phone,
            'crop'         => ucfirst(strtolower($crop)),
            'quantity'     => (float) $quantity,
            'unit'         => strtolower($unit),
            'price'        => (float) $price,
            'currency'     => 'BWP',
            'status'       => 'available',
        ]);

        $reply = "Produce listed!\n\nCrop: {$crop}\nQty: {$quantity}{$unit}\nPrice: P{$price}\n\nNow visible on Molemi-Link.";

        $this->sendSms($phone, $reply);

        return response()->json([
            'success'  => true,
            'response' => $reply,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // LOGIN
    // ─────────────────────────────────────────────────────────────────
    private function handleLogin(string $phone, string $message): \Illuminate\Http\JsonResponse
    {
        $parts = preg_split('/\s+/', trim($message), 2);

        $pin = $parts[1] ?? null;

        if (!$pin) {

            $reply = "Invalid format.\n\nUse: LOGIN 1234";

            $this->sendSms($phone, $reply);

            return response()->json([
                'error'    => 'LOGIN_FORMAT',
                'response' => $reply,
            ]);
        }

        $farmer = Farmer::where('phone', $phone)
            ->whereNotNull('pin')
            ->first();

        if (!$farmer) {

            $reply = "No account found for {$phone}.\n\nSend REGISTER to create one.";

            $this->sendSms($phone, $reply);

            return response()->json([
                'error'    => 'NOT_FOUND',
                'response' => $reply,
            ]);
        }

        if (!Hash::check($pin, $farmer->pin)) {

            $reply = "Incorrect PIN. Please try again.\n\nFormat: LOGIN 1234";

            $this->sendSms($phone, $reply);

            return response()->json([
                'error'    => 'WRONG_PIN',
                'response' => $reply,
            ]);
        }

        $reply = "Welcome back, {$farmer->name}!\n\nList produce with:\nSELL [crop] [qty] [price]\n\nExample: SELL Maize 100kg P20";

        $this->sendSms($phone, $reply);

        return response()->json([
            'success'  => true,
            'action'   => 'LOGIN',
            'response' => $reply,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // REGISTER FLOW
    // ─────────────────────────────────────────────────────────────────
    private function handleRegister(string $phone, string $message, string $upper): \Illuminate\Http\JsonResponse
    {
        // STEP 1
        if ($upper === 'REGISTER') {

            $existing = Farmer::where('phone', $phone)
                ->whereNotNull('pin')
                ->first();

            if ($existing) {

                $reply = "Account already exists.\n\nLOGIN [PIN]";

                $this->sendSms($phone, $reply);

                return response()->json([
                    'error'    => 'ALREADY_REGISTERED',
                    'response' => $reply,
                ]);
            }

            Farmer::where('phone', $phone)
                ->whereNull('pin')
                ->delete();

            Farmer::create([
                'phone' => $phone
            ]);

            $reply = 'Welcome to Molemi-Link! Enter your full names.';

            $this->sendSms($phone, $reply);

            return response()->json([
                'response' => $reply
            ]);
        }

        $farmer = Farmer::where('phone', $phone)
            ->whereNull('pin')
            ->first();

        if (!$farmer) {

            $reply = 'Send REGISTER to begin.';

            $this->sendSms($phone, $reply);

            return response()->json([
                'error'    => 'NO_SESSION',
                'response' => $reply,
            ]);
        }

        // STEP 2 NAME
        if (is_null($farmer->name)) {

            $farmer->name = trim($message);
            $farmer->save();

            $reply = 'Enter your village.';

            $this->sendSms($phone, $reply);

            return response()->json([
                'response' => $reply
            ]);
        }

        // STEP 3 VILLAGE
        if (is_null($farmer->village)) {

            $farmer->village = trim($message);
            $farmer->save();

            $reply = 'Enter your Omang number (9 digits).';

            $this->sendSms($phone, $reply);

            return response()->json([
                'response' => $reply
            ]);
        }

        // STEP 4 OMANG
        if (is_null($farmer->omang_no)) {

            if (!preg_match('/^\d{9}$/', trim($message))) {

                $reply = 'Omang number must be exactly 9 digits.';

                $this->sendSms($phone, $reply);

                return response()->json([
                    'error'    => 'INVALID_OMANG',
                    'response' => $reply,
                ]);
            }

            $farmer->omang_no = trim($message);
            $farmer->save();

            $reply = 'Create a 4-digit PIN.';

            $this->sendSms($phone, $reply);

            return response()->json([
                'response' => $reply
            ]);
        }

        // STEP 5 PIN
        if (is_null($farmer->pin)) {

            if (!preg_match('/^\d{4}$/', trim($message))) {

                $reply = 'PIN must be exactly 4 digits.';

                $this->sendSms($phone, $reply);

                return response()->json([
                    'error'    => 'INVALID_PIN',
                    'response' => $reply,
                ]);
            }

            $farmer->pin = bcrypt($message);
            $farmer->save();

            $reply = "Registration complete! Welcome {$farmer->name}.";

            $this->sendSms($phone, $reply);

            return response()->json([
                'success'  => true,
                'response' => $reply,
            ]);
        }

        $reply = 'Something went wrong. Send REGISTER again.';

        $this->sendSms($phone, $reply);

        return response()->json([
            'response' => $reply
        ]);
    }

     // ─────────────────────────────────────────────────────────────────
    // RESET PIN — STEP 1: farmer sends RESETPIN
    // ─────────────────────────────────────────────────────────────────
    private function initiateResetPin(string $phone): \Illuminate\Http\JsonResponse
    {
        $farmer = Farmer::where('phone', $phone)->whereNotNull('pin')->first();
 
        // Phone not registered at all
        if (!$farmer) {
            $reply = "No account found for {$phone}.\n\nSend REGISTER to create one.";
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'NOT_FOUND', 'response' => $reply]);
        }
 
        // Mark farmer as in reset flow — awaiting Omang verification
        $farmer->reset_session = 'awaiting_omang';
        $farmer->save();
 
        $reply = "PIN Reset requested.\n\nTo verify your identity, enter your 9-digit Omang number.";
        $this->sendSms($phone, $reply);
 
        return response()->json([
            'response' => $reply,
            'action'   => 'RESET_INITIATED',
        ]);
    }
 
    // ─────────────────────────────────────────────────────────────────
    // RESET PIN — STEP 2: farmer sends their Omang number
    // ─────────────────────────────────────────────────────────────────
    private function handleResetOmang(string $phone, string $message, Farmer $farmer): \Illuminate\Http\JsonResponse
    {
        $input = trim($message);
 
        // Validate format first
        if (!preg_match('/^\d{9}$/', $input)) {
            $reply = "Invalid Omang number. It must be exactly 9 digits.\n\nTry again or send RESETPIN to restart.";
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'INVALID_OMANG', 'response' => $reply]);
        }
 
        // Check Omang matches what's on file
        if ($input !== $farmer->omang_no) {
            // Wrong Omang — cancel the reset session for security
            $farmer->reset_session = null;
            $farmer->save();
 
            $reply = "Omang number does not match our records.\n\nReset cancelled for security.\n\nSend RESETPIN to try again.";
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'OMANG_MISMATCH', 'response' => $reply]);
        }
 
        // Omang verified — ask for new PIN
        $farmer->reset_session = 'awaiting_pin';
        $farmer->save();
 
        $reply = "Identity verified! ✓\n\nEnter your new 4-digit PIN.";
        $this->sendSms($phone, $reply);
 
        return response()->json([
            'response' => $reply,
            'action'   => 'OMANG_VERIFIED',
        ]);
    }
 
    // ─────────────────────────────────────────────────────────────────
    // RESET PIN — STEP 3: farmer sends their new PIN
    // ─────────────────────────────────────────────────────────────────
    private function handleResetNewPin(string $phone, string $message, Farmer $farmer): \Illuminate\Http\JsonResponse
    {
        $input = trim($message);
 
        // Validate PIN format
        if (!preg_match('/^\d{4}$/', $input)) {
            $reply = "PIN must be exactly 4 digits.\n\nTry again or send RESETPIN to restart.";
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'INVALID_PIN', 'response' => $reply]);
        }
 
        // Save new hashed PIN and clear the reset session
        $farmer->pin           = bcrypt($input);
        $farmer->reset_session = null;
        $farmer->save();
 
        $reply = "PIN reset successfully! ✓\n\nYou can now login with:\nLOGIN {$input}\n\nThen list produce with:\nSELL [crop] [qty] [price]";
        $this->sendSms($phone, $reply);
 
        return response()->json([
            'success'  => true,
            'action'   => 'PIN_RESET',
            'response' => $reply,
        ]);
    }
 

    // ─────────────────────────────────────────────────────────────────
    // FARMER REPLY TO BUYER
    // ─────────────────────────────────────────────────────────────────
    private function handleFarmerReply(string $farmerPhone, string $message): \Illuminate\Http\JsonResponse
    {
        $parts = preg_split('/\s+/', trim($message), 3);

        $buyerPhone = $parts[1] ?? null;
        $replyText  = $parts[2] ?? null;

        if (!$buyerPhone || !$replyText) {

            $hint = "To reply:\nREPLY [buyer phone] [message]";

            $this->sendSms($farmerPhone, $hint);

            return response()->json([
                'error'    => 'INVALID_REPLY_FORMAT',
                'response' => $hint,
            ]);
        }

        $farmer = Farmer::where('phone', $farmerPhone)->first();

        $farmerName = $farmer->name ?? 'The farmer';

        // SMS TO BUYER
        $buyerSms = "MOLEMI-LINK FARMER REPLY\n\n"
                  . "From: {$farmerName}\n"
                  . "Phone: {$farmerPhone}\n\n"
                  . "Message:\n{$replyText}";

        $this->sendSms($buyerPhone, $buyerSms);

        // CONFIRMATION TO FARMER
        $confirm = "Your reply was sent successfully to {$buyerPhone}.";

        $this->sendSms($farmerPhone, $confirm);

        // SAVE IN-APP NOTIFICATION
        $buyer = User::where('phone', $buyerPhone)
            ->orWhere('phone', ltrim($buyerPhone, '+267'))
            ->first();

        if ($buyer) {
    // Try to find the relevant listing for context
    $listing = ProduceListing::where('farmer_phone', $farmerPhone)
        ->where('status', 'available')
        ->latest()
        ->first();

    UserNotification::create([
        'user_id' => $buyer->id,
        'title'   => "Reply from {$farmerName}",
        'message' => $replyText,
        'type'    => 'farmer_reply',
        'meta'    => [                          // ← pass array, not json_encode()
            'farmer_name'  => $farmerName,
            'farmer_phone' => $farmerPhone,
            'listing_id'   => $listing?->id,
            'crop'         => $listing?->crop ?? 'produce',
        ],
    ]);
}

        return response()->json([
            'success'  => true,
            'response' => $confirm,
        ]);
    }
}