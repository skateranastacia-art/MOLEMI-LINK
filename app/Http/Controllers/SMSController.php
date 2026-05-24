<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\ProduceListing;
use AfricasTalking\SDK\AfricasTalking;

class SmsController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // Africa's Talking — send an SMS back to the farmer
    // Called at the end of every flow so the farmer gets a real SMS.
    // ─────────────────────────────────────────────────────────────────
    private function sendSms(string $phone, string $message): void
    {
        try {
            $AT  = new AfricasTalking(
                env('AT_USERNAME'),   // set in .env
                env('AT_API_KEY')     // set in .env
            );

            $AT->sms()->send([
                'to'      => $phone,
                'message' => $message,
                // 'from' => env('AT_SENDER_ID'), // uncomment if you have an approved sender ID
            ]);

        } catch (\Exception $e) {
            // Log the error but don't crash the response —
            // the farmer's data is already saved even if SMS fails.
            \Log::error("Africa's Talking SMS failed to {$phone}: " . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // MAIN ENTRY POINT
    // Called by Africa's Talking webhook AND by the local SMS simulator.
    //
    // Africa's Talking posts to your webhook with these fields:
    //   from    → farmer's phone number  (mapped to 'phone' below)
    //   text    → SMS message body       (mapped to 'message' below)
    //
    // Your simulator posts: { phone, message } — same shape.
    // ─────────────────────────────────────────────────────────────────
    public function handle(Request $request)
    {
        // Africa's Talking uses 'from' and 'text'.
        // Fall back to 'phone' and 'message' for the local simulator.
        $phone   = trim($request->input('from')    ?? $request->input('phone',   ''));
        $message = trim($request->input('text')    ?? $request->input('message', ''));
        $upper   = strtoupper($message);

        if (! $phone || ! $message) {
            return response()->json(['error' => 'Missing phone or message.'], 400);
        }

        // ── SELL command ──────────────────────────────────────────────
        if (str_starts_with($upper, 'SELL ')) {
            return $this->handleSell($phone, $message);
        }

        // ── LOGIN command ─────────────────────────────────────────────
        if (str_starts_with($upper, 'LOGIN')) {
            return $this->handleLogin($phone, $message);
        }

        // ── REGISTER flow ─────────────────────────────────────────────
        return $this->handleRegister($phone, $message, $upper);
    }

    // ─────────────────────────────────────────────────────────────────
    // SELL — saves produce listing to DB and confirms via SMS
    // ─────────────────────────────────────────────────────────────────
    private function handleSell(string $phone, string $message): \Illuminate\Http\JsonResponse
    {
        $farmer = Farmer::where('phone', $phone)->whereNotNull('pin')->first();

        if (! $farmer) {
            $reply = 'You must complete registration before listing produce.';
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'NOT_REGISTERED', 'response' => $reply]);
        }

        $pattern = '/^SELL\s+(\S+)\s+(\d+(?:\.\d+)?)(kg|g|tonnes?|bags?|crates?|bundles?)\s+P(\d+(?:\.\d+)?)$/i';

        if (! preg_match($pattern, trim($message), $m)) {
            $reply = "Invalid format.\n\nUse: SELL Maize 100kg P20\nUnits: kg, g, tonnes, bags, crates, bundles";
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'INVALID_FORMAT', 'response' => $reply]);
        }

        [, $crop, $quantity, $unit, $price] = $m;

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
            'listing'  => [
                'crop'     => ucfirst(strtolower($crop)),
                'quantity' => $quantity,
                'unit'     => strtolower($unit),
                'price'    => $price,
            ],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // LOGIN — verify PIN and welcome farmer back
    // ─────────────────────────────────────────────────────────────────
    private function handleLogin(string $phone, string $message): \Illuminate\Http\JsonResponse
    {
        $parts = preg_split('/\s+/', trim($message), 2);
        $pin   = $parts[1] ?? null;

        if (! $pin) {
            $reply = "Invalid format.\n\nUse: LOGIN 1234";
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'LOGIN_FORMAT', 'response' => $reply]);
        }

        $farmer = Farmer::where('phone', $phone)->whereNotNull('pin')->first();

        if (! $farmer) {
            $reply = "No account found for {$phone}.\n\nSend REGISTER to create one.";
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'NOT_FOUND', 'response' => $reply]);
        }

        if (! \Hash::check($pin, $farmer->pin)) {
            $reply = "Incorrect PIN. Please try again.\n\nFormat: LOGIN 1234";
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'WRONG_PIN', 'response' => $reply]);
        }

        $reply = "Welcome back, {$farmer->name}!\n\nList produce with:\nSELL [crop] [qty] [price]\n\nExample: SELL Maize 100kg P20";
        $this->sendSms($phone, $reply);

        return response()->json([
            'success'  => true,
            'action'   => 'LOGIN',
            'response' => $reply,
            'farmer'   => [
                'name'     => $farmer->name,
                'village'  => $farmer->village,
                'omang_no' => $farmer->omang_no,
            ],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // REGISTER — multi-step flow: REGISTER → name → village → omang → PIN
    // ─────────────────────────────────────────────────────────────────
    private function handleRegister(string $phone, string $message, string $upper): \Illuminate\Http\JsonResponse
    {
        // ── Step 1: REGISTER keyword ──────────────────────────────────
        if ($upper === 'REGISTER') {

            $existing = Farmer::where('phone', $phone)->whereNotNull('pin')->first();

            if ($existing) {
                $reply = "Account already exists for {$phone}.\n\nTo login send:\nLOGIN [your PIN]\n\nExample: LOGIN 1234";
                $this->sendSms($phone, $reply);
                return response()->json([
                    'error'    => 'ALREADY_REGISTERED',
                    'action'   => 'PROMPT_LOGIN',
                    'response' => $reply,
                ]);
            }

            // Wipe any stale in-progress record and start fresh
            Farmer::where('phone', $phone)->whereNull('pin')->delete();
            Farmer::create(['phone' => $phone]);

            $reply = 'Welcome to Molemi-Link! Enter your full names.';
            $this->sendSms($phone, $reply);
            return response()->json(['response' => $reply]);
        }

        // ── Steps 2–5: find the in-progress record ────────────────────
        $farmer = Farmer::where('phone', $phone)->whereNull('pin')->first();

        if (! $farmer) {
            $registered = Farmer::where('phone', $phone)->whereNotNull('pin')->first();

            if ($registered) {
                $reply = "You are already registered, {$registered->name}.\n\nTo login send:\nLOGIN [your PIN]\n\nExample: LOGIN 1234";
                $this->sendSms($phone, $reply);
                return response()->json([
                    'error'    => 'ALREADY_REGISTERED',
                    'action'   => 'PROMPT_LOGIN',
                    'response' => $reply,
                ]);
            }

            $reply = 'Send REGISTER to begin.';
            $this->sendSms($phone, $reply);
            return response()->json(['error' => 'NO_SESSION', 'response' => $reply]);
        }

        // ── Step 2: full name ─────────────────────────────────────────
        if (is_null($farmer->name)) {
            if (strlen(trim($message)) < 2) {
                $reply = 'Please enter your full names.';
                $this->sendSms($phone, $reply);
                return response()->json(['error' => 'INVALID_NAME', 'response' => $reply]);
            }
            $farmer->name = trim($message);
            $farmer->save();

            $reply = 'Enter your village.';
            $this->sendSms($phone, $reply);
            return response()->json(['response' => $reply]);
        }

        // ── Step 3: village ───────────────────────────────────────────
        if (is_null($farmer->village)) {
            if (strlen(trim($message)) < 2) {
                $reply = 'Please enter your village name.';
                $this->sendSms($phone, $reply);
                return response()->json(['error' => 'INVALID_VILLAGE', 'response' => $reply]);
            }
            $farmer->village = trim($message);
            $farmer->save();

            $reply = 'Enter your Omang number (national ID).';
            $this->sendSms($phone, $reply);
            return response()->json(['response' => $reply]);
        }

        // ── Step 4: Omang number ──────────────────────────────────────
        if (is_null($farmer->omang_no)) {
            if (! preg_match('/^\d{9}$/', trim($message))) {
                $reply = 'Omang number must be exactly 9 digits. Try again.';
                $this->sendSms($phone, $reply);
                return response()->json(['error' => 'INVALID_OMANG', 'response' => $reply]);
            }
            $farmer->omang_no = trim($message);
            $farmer->save();

            $reply = 'Create a 4-digit PIN.';
            $this->sendSms($phone, $reply);
            return response()->json(['response' => $reply]);
        }

        // ── Step 5: PIN ───────────────────────────────────────────────
        if (is_null($farmer->pin)) {
            if (! preg_match('/^\d{4}$/', $message)) {
                $reply = 'PIN must be exactly 4 digits. Try again.';
                $this->sendSms($phone, $reply);
                return response()->json(['error' => 'INVALID_PIN', 'response' => $reply]);
            }

            $farmer->pin = bcrypt($message);
            $farmer->save();

            $reply = "Registration complete! Welcome {$farmer->name}.\n\nList produce with:\nSELL [crop] [qty] [price]\n\nExample: SELL Maize 100kg P20";
            $this->sendSms($phone, $reply);

            return response()->json([
                'success'  => true,
                'action'   => 'REGISTERED',
                'response' => $reply,
                'farmer'   => [
                    'name'     => $farmer->name,
                    'village'  => $farmer->village,
                    'omang_no' => $farmer->omang_no,
                ],
            ]);
        }

        // Fallback
        $reply = 'Something went wrong. Send REGISTER to start again.';
        $this->sendSms($phone, $reply);
        return response()->json(['response' => $reply]);
    }
}