<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProduceListing;
use App\Models\UserNotification;
use GuzzleHttp\Client;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // ── Validate ──────────────────────────────────────────────────
        $request->validate([
            'listing_id'  => 'required|exists:produce_listings,id',
            'message'     => 'required|string|min:5|max:300',
            'buyer_phone' => 'required|string|min:7|max:20',
        ]);

        // ── Logged-in buyer from users table ──────────────────────────
        /** @var \App\Models\User $buyer */
        $buyer = auth()->user();

        // ── Load listing + farmer ─────────────────────────────────────
        $listing = ProduceListing::with('farmer')->findOrFail($request->listing_id);
        $farmer  = $listing->farmer;

        if (! $farmer) {
            return response()->json(['error' => 'Farmer not found.'], 404);
        }

        // ── Buyer details from users table ────────────────────────────
        $buyerPhone = $buyer->phone ?? $request->buyer_phone;
        $buyerName  = $buyer->name;
        $district   = $buyer->district ?? 'Unknown district';

        // Ensure full Botswana country code on buyer phone
        if (! str_starts_with($buyerPhone, '+')) {
            $buyerPhone = '+267' . ltrim($buyerPhone, '0');
        }

        $crop     = ucfirst($listing->crop);
        $quantity = $listing->quantity . $listing->unit;
        $price    = 'P' . number_format($listing->price, 2);

        // ── Build SMS to farmer ───────────────────────────────────────
        $sms = "MOLEMI-LINK BUYER INQUIRY\n\n"
             . "Buyer: {$buyerName}\n"
             . "Phone: {$buyerPhone}\n"
             . "District: {$district}\n\n"
             . "Listing: {$crop} | {$quantity} @ {$price}\n\n"
             . "Message:\n{$request->message}\n\n"
             . "To reply send:\nREPLY {$buyerPhone} [your message]";

        // ── Send SMS via Africa's Talking ─────────────────────────────
        try {
            $client = new Client([
                'verify' => false, // local dev only — set true in production
                'curl'   => [CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2],
            ]);

            $atUrl = env('AT_ENVIRONMENT') === 'production'
                ? 'https://api.africastalking.com/version1/messaging'
                : 'https://api.sandbox.africastalking.com/version1/messaging';

            $client->post($atUrl, [
                'headers' => [
                    'apiKey'       => env('AT_API_KEY'),
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'Accept'       => 'application/json',
                ],
                'form_params' => [
                    'username' => env('AT_USERNAME'),
                    'to'       => $farmer->phone,
                    'message'  => $sms,
                ],
            ]);

            \Log::info("Buyer inquiry SMS sent | Farmer: {$farmer->phone} | Buyer: {$buyerName} ({$buyerPhone})");

        } catch (\Exception $e) {
            \Log::error("Buyer inquiry SMS failed to {$farmer->phone}: " . $e->getMessage());

            return response()->json([
                'error' => 'Could not notify the farmer right now. Please try again shortly.',
            ], 500);
        }

        // ── Save in-app notification for the buyer ────────────────────
        // This only runs if the SMS above succeeded (no exception thrown)
        UserNotification::create([
            'user_id' => $buyer->id,
            'title'   => 'Inquiry Sent',
            'message' => "Your inquiry for {$crop} ({$quantity} @ {$price}) was sent to {$farmer->name}. You will be notified when they reply.",
            'type'    => 'inquiry_sent',
            'meta'    => [
                'listing_id'   => $listing->id,
                'crop'         => $crop,
                'farmer_name'  => $farmer->name,
                'farmer_phone' => $farmer->phone,
            ],
        ]);

        return response()->json(['success' => true]);
    }
}