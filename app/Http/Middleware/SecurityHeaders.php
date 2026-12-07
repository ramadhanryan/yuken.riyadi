<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(18));
        $request->attributes->set('csp_nonce', $nonce);

        $response = $next($request);
        $contentType = (string) $response->headers->get('Content-Type');

        if (str_contains($contentType, 'text/html')) {
            $content = $response->getContent();

            if (is_string($content) && $content !== '') {
                $content = preg_replace_callback(
                    '/<(script|style)\b([^>]*)>/i',
                    static function (array $match) use ($nonce): string {
                        if (preg_match('/\bnonce\s*=/i', $match[2])) {
                            return $match[0];
                        }

                        return '<'.$match[1].$match[2].' nonce="'.$nonce.'">';
                    },
                    $content,
                );

                $response->setContent($content);
            }

            $isFilamentPanel = str($request->path())->startsWith('yuken');

            $scriptSources = ["'self'", "'nonce-{$nonce}'"];

            // Livewire's Alpine expressions require dynamic evaluation.
            $scriptSources[] = "'unsafe-eval'";

            $connectSources = ["'self'"];
            if (app()->environment('local')) {
                $connectSources[] = 'ws://[::1]:5173';
            }

            $styleSources = ["'self'"];

            // Non-Filament pages: nonce must be in style-src since
            // the middleware adds nonce to inline <style> tags.
            if (! $isFilamentPanel) {
                $styleSources[] = "'nonce-{$nonce}'";
            }

            // Filament uses inline style attributes for layout and dynamic state.
            if ($isFilamentPanel) {
                $styleSources[] = "'unsafe-inline'";
            }

            $policy = [
                "default-src 'self'",
                "base-uri 'self'",
                "object-src 'none'",
                "script-src ".implode(' ', $scriptSources),
                "style-src ".implode(' ', $styleSources),
                "img-src 'self' data: https://laravel.com",
                "font-src 'self' data: https://fonts.bunny.net",
                'connect-src '.implode(' ', $connectSources),
                "frame-src 'self' https://maps.google.com https://www.google.com",
                "form-action 'self'",
                "frame-ancestors 'self'",
            ];

            $response->headers->set('Content-Security-Policy', implode('; ', $policy));
        }

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        if (app()->environment('production') && $request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}