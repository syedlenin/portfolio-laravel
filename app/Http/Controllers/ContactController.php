<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function store(Request $request): JsonResponse
    {
        // Rate limiting: 3 messages per hour per IP
        $key = 'contact.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'message' => "Too many requests. Please try again in {$seconds} seconds.",
            ], 429);
        }
        RateLimiter::hit($key, 3600);

        $validated = $request->validate([
            'name'    => 'required|string|min:2|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|min:5|max:200',
            'budget'  => 'nullable|string|max:100',
            'message' => 'required|string|min:20|max:2000',
        ]);

        $message = ContactMessage::create([
            ...$validated,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send email notification to admin
        try {
            $adminEmail = config('app.admin_email');
            if ($adminEmail) {
                Mail::send('emails.contact-notification', ['contactMessage' => $message], function ($m) use ($message, $adminEmail) {
                    $m->to($adminEmail)
                      ->subject("New Contact Message: {$message->subject}")
                      ->replyTo($message->email, $message->name);
                });
            }

            // Send auto-reply to sender
            $autoreplyData = [
                'senderName'   => $message->name,
                'subject'      => $message->subject,
                'ownerName'    => SiteSetting::get('owner_name', config('app.name')),
                'portfolioUrl' => route('home'),
                'githubUrl'    => SiteSetting::get('github_url'),
                'linkedinUrl'  => SiteSetting::get('linkedin_url'),
            ];

            Mail::send('emails.contact-autoreply', $autoreplyData, function ($m) use ($message) {
                $m->to($message->email, $message->name)
                  ->subject("Thank you for contacting me – I'll get back to you soon!");
            });
        } catch (\Exception $e) {
            // Log but don't fail
            Log::warning("Contact email failed: " . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you, your message has been sent. I will reply by email.',
        ]);
    }
}
