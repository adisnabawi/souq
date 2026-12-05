<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds a Content Security Policy and other hardening headers to every web response.
 */
class SecurityHeaders
{
    /**
     * Third-party origins the pages load assets from.
     */
    private const CDN_SCRIPTS = ['https://cdn.jsdelivr.net', 'https://code.jquery.com'];
    private const CDN_STYLES = ['https://cdn.jsdelivr.net', 'https://cdnjs.cloudflare.com', 'https://fonts.bunny.net'];
    private const CDN_FONTS = ['https://cdnjs.cloudflare.com', 'https://fonts.bunny.net'];

    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Vite::useCspNonce();

        $response = $next($request);

        $headers = $response->headers;

        if (config('security.csp.enabled') && ! $headers->has('Content-Security-Policy')) {
            $name = config('security.csp.report_only')
                ? 'Content-Security-Policy-Report-Only'
                : 'Content-Security-Policy';
            $headers->set($name, $this->policy($request, $nonce));
        }

        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', implode(', ', [
            'accelerometer=()', 'autoplay=()', 'browsing-topics=()', 'camera=()', 'display-capture=()',
            'geolocation=()', 'gyroscope=()', 'magnetometer=()', 'microphone=()', 'midi=()',
            'payment=()', 'usb=()', 'xr-spatial-tracking=()',
        ]));
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $headers->set('Cross-Origin-Resource-Policy', 'same-site');
        $headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $headers->remove('X-Powered-By');
        if (! headers_sent()) {
            header_remove('X-Powered-By');
        }

        if ($request->isSecure()) {
            $maxAge = (int) config('security.hsts_max_age');
            $headers->set('Strict-Transport-Security', "max-age={$maxAge}; includeSubDomains");
        }

        return $response;
    }

    private function policy(Request $request, string $nonce): string
    {
        $scripts = ["'self'", "'nonce-{$nonce}'", ...self::CDN_SCRIPTS];
        $styles = ["'self'", "'nonce-{$nonce}'", ...self::CDN_STYLES];
        $connect = ["'self'"];

        // Allow the Vite dev server while `npm run dev` is running.
        if (Vite::isRunningHot()) {
            $hot = rtrim(trim((string) file_get_contents(Vite::hotFile())), '/');
            $ws = preg_replace('/^http/', 'ws', $hot);
            array_push($scripts, $hot);
            array_push($styles, $hot);
            array_push($connect, $hot, $ws);
        }

        $directives = [
            'default-src' => ["'self'"],
            'script-src' => $scripts,
            'style-src' => $styles,
            // style="" attributes (Bootstrap utilities, gallery plugin) cannot carry a nonce.
            'style-src-attr' => ["'unsafe-inline'"],
            'img-src' => ["'self'", 'data:', 'blob:'],
            'font-src' => ["'self'", 'data:', ...self::CDN_FONTS],
            'connect-src' => $connect,
            'frame-src' => ["'none'"],
            'object-src' => ["'none'"],
            'base-uri' => ["'self'"],
            'form-action' => ["'self'"],
            'frame-ancestors' => ["'self'"],
            'manifest-src' => ["'self'"],
            'worker-src' => ["'self'"],
        ];

        $policy = [];
        foreach ($directives as $name => $sources) {
            $policy[] = $name . ' ' . implode(' ', array_unique($sources));
        }

        if ($request->isSecure()) {
            $policy[] = 'upgrade-insecure-requests';
        }

        if ($uri = config('security.csp.report_uri')) {
            $policy[] = 'report-uri ' . $uri;
        }

        return implode('; ', $policy);
    }
}
