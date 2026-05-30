<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = UserNotification::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return response()->json($notifications);
    }

    public function markRead($id)
    {
        UserNotification::where('id', $id)
            ->where('user_id', auth()->id())
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        UserNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

   public function reply(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|min:2|max:500']);

        $notification = UserNotification::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $meta        = $notification->meta ?? [];
        $farmerPhone = $meta['farmer_phone'] ?? null;
        $farmerName  = $meta['farmer_name']  ?? 'Farmer';
        $crop        = $meta['crop']         ?? 'produce';
        $listingId   = $meta['listing_id']   ?? null;

        if (!$farmerPhone) {
            return response()->json([
                'success' => false,
                'error'   => 'No farmer contact found for this notification.',
            ], 422);
        }

        /** @var \App\Models\User $buyer */
        $buyer      = auth()->user();
        $buyerName  = $buyer->name;
        $buyerPhone = $buyer->phone ?? 'Not provided';

        // Ensure full Botswana country code
        if ($buyerPhone !== 'Not provided' && !str_starts_with($buyerPhone, '+')) {
            $buyerPhone = '+267' . ltrim($buyerPhone, '0');
        }

        $sms = "MOLEMI-LINK BUYER REPLY\n\n"
             . "From: {$buyerName}\n"
             . "Phone: {$buyerPhone}\n\n"
             . "Re: {$crop}\n\n"
             . "Message:\n{$request->message}\n\n"
             . "To reply send:\nREPLY {$buyerPhone} [your message]";

        // ── Send SMS via Africa's Talking ─────────────────────────────
        try {
            $client = new Client([
                'verify' => false,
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
                    'to'       => $farmerPhone,
                    'message'  => $sms,
                ],
            ]);

            \Log::info("Buyer reply SMS sent | Farmer: {$farmerPhone} | Buyer: {$buyerName}");

        } catch (\Exception $e) {
            \Log::error("Buyer reply SMS failed to {$farmerPhone}: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'error'   => 'Could not send reply right now. Please try again shortly.',
            ], 500);
        }

        // ── Mark original notification as read ────────────────────────
        $notification->update(['is_read' => true]);

        // ── Save a sent-reply notification for the buyer's records ─────
        UserNotification::create([
            'user_id' => $buyer->id,
            'title'   => 'Reply sent to ' . $farmerName,
            'message' => $request->message,
            'type'    => 'inquiry_sent',
            'is_read' => true,
            'meta'    => [
                'listing_id'   => $listingId,
                'crop'         => $crop,
                'farmer_name'  => $farmerName,
                'farmer_phone' => $farmerPhone,
            ],
        ]);

        return response()->json(['success' => true]);
    }
}