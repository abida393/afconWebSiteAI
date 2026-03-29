<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionWelcome;
use Illuminate\Support\Facades\Log;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->input('email');

        try {
            Mail::to($email)->send(new SubscriptionWelcome());
            return response()->json(['message' => 'Subscribed successfully!']);
        } catch (\Exception $e) {
            Log::error("Newsletter Subscription Error: " . $e->getMessage());
            return response()->json(['error' => 'Failed to send subscription email.'], 500);
        }
    }
}
