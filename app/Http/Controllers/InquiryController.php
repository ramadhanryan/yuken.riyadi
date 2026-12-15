<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    private const DISPOSABLE_DOMAINS = [
        'mailinator.com',
        'tempmail.com',
        'guerrillamail.com',
        '10minutemail.com',
        'yopmail.com',
        'throwawaymail.com',
        'trashmail.com',
        'sharklasers.com',
        'getnada.com',
        'dispostable.com',
    ];

    public function store(Request $request): JsonResponse
    {
        // Honeypot: bots often fill hidden fields.
        if (filled($request->input('website'))) {
            return response()->json([
                'message' => 'Thank you! Your inquiry has been received. Our team replies within 2 business days.',
            ], 201);
        }

        // Minimum fill-time check to block instant bot submissions.
        $startedAt = (int) $request->input('_form_started_at', 0);
        if ($startedAt > 0 && (time() - $startedAt) < 2) {
            return response()->json([
                'message' => 'Please take a moment to review your details before submitting.',
            ], 422);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => [
                'required',
                'email:rfc',
                'max:180',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $domain = strtolower(substr(strrchr((string) $value, '@') ?: '', 1));
                    if (in_array($domain, self::DISPOSABLE_DOMAINS, true)) {
                        $fail('Please use a valid business or personal email address.');
                    }
                },
            ],
            'phone' => [
                'required',
                'regex:/^[0-9]{7,15}$/',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $digits = (string) $value;
                    if (preg_match('/^(\d)\1+$/', $digits) || str_contains('01234567890123456789', $digits)) {
                        $fail('Please enter a valid phone number.');
                    }
                },
            ],
            'message' => [
                'required',
                'string',
                'min:10',
                'max:5000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $urlCount = preg_match_all('/https?:\/\/|www\./i', (string) $value);
                    if ($urlCount > 2) {
                        $fail('Message contains too many links.');
                    }
                },
            ],
        ], [
            'phone.regex' => 'Phone number must be between 7 and 15 digits (numbers only).',
            'message.min' => 'Please provide at least 10 characters in your message.',
        ]);

        Inquiry::create([
            ...$validated,
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'message' => 'Thank you! Your inquiry has been received. Our team replies within 2 business days.',
        ], 201);
    }
}
