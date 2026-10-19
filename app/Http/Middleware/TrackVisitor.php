<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AnalyticsVisitor;
use Illuminate\Support\Str;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Perform logging after response generation or on termination safely
        try {
            $this->logVisitor($request);
        } catch (\Throwable $e) {
            // Tracking must never break any page view
        }

        return $response;
    }

    /**
     * Safely record visitor log if request qualifies
     */
    protected function logVisitor(Request $request): void
    {
        // 1. Only track GET requests
        if (!$request->isMethod('GET')) {
            return;
        }

        // 2. Skip AJAX or JSON requests
        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return;
        }

        $path = trim($request->path(), '/');

        // 3. Skip admin, customer portal, auth API, migrations, and checkout processing
        if (
            $request->is('admin*') ||
            $request->is('customer*') ||
            $request->is('app/sso*') ||
            $request->is('cart/mini*') ||
            $request->is('fix-analytics-blogs-migration*')
        ) {
            return;
        }

        // 4. Skip static assets, feeds, and utility endpoints
        if (
            $request->is('sitemap.xml', 'robots.txt', 'llms.txt', 'blogs/feed', 'favicon.ico') ||
            preg_match('/\.(css|js|jpg|jpeg|png|gif|webp|svg|ico|woff|woff2|ttf|eot|map|json|xml|txt)$/i', $path)
        ) {
            return;
        }

        $userAgent = $request->header('User-Agent', '');

        // 5. Skip known bots & search crawlers (including AI crawlers)
        if ($this->isBot($userAgent)) {
            return;
        }

        // 6. Safe IP Resolution
        $ip = $this->getClientIp($request);
        if (empty($ip)) {
            return;
        }

        $today = now()->toDateString();
        $browser = $this->detectBrowser($userAgent);
        $deviceType = $this->detectDevice($userAgent);
        $pageUrl = $request->fullUrl();
        $referrerUrl = $this->parseReferrer($request->header('referer'));

        // 7. Check if unique for today
        // Unique = first visit from this IP on this calendar date
        $alreadyVisitedToday = AnalyticsVisitor::where('ip_address', $ip)
            ->where('visit_date', $today)
            ->exists();

        AnalyticsVisitor::create([
            'ip_address' => substr($ip, 0, 45),
            'browser' => substr($browser, 0, 100),
            'device_type' => substr($deviceType, 0, 50),
            'page_url' => substr($pageUrl, 0, 1000),
            'referrer_url' => $referrerUrl ? substr($referrerUrl, 0, 1000) : null,
            'visit_date' => $today,
            'is_unique_for_day' => !$alreadyVisitedToday,
            'user_agent' => substr($userAgent, 0, 2000),
        ]);
    }

    /**
     * Resolve true client IP handling Cloudflare, proxies, and standard headers
     */
    protected function getClientIp(Request $request): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'HTTP_CLIENT_IP',
        ];

        foreach ($headers as $header) {
            $val = $request->server($header);
            if (!empty($val)) {
                // Handle multiple comma-separated IPs (e.g. client, proxy1, proxy2)
                $ips = explode(',', $val);
                $firstIp = trim($ips[0]);
                if (filter_var($firstIp, FILTER_VALIDATE_IP)) {
                    return $firstIp;
                }
            }
        }

        return $request->ip() ?: '127.0.0.1';
    }

    /**
     * Check if user agent is a bot / web crawler
     */
    protected function isBot(string $ua): bool
    {
        if (empty($ua)) {
            return false;
        }

        $botPatterns = [
            'bot', 'crawl', 'spider', 'slurp', 'mediapartners',
            'googlebot', 'bingbot', 'yandex', 'baidu', 'duckduckbot',
            'gptbot', 'chatgpt-user', 'claudebot', 'claude-web', 'anthropic-ai',
            'perplexitybot', 'google-extended', 'applebot-extended', 'bytespider',
            'facebookexternalhit', 'twitterbot', 'linkedinbot', 'whatsapp',
            'semrushbot', 'ahrefsbot', 'mj12bot', 'dotbot', 'screaming frog'
        ];

        $lowerUa = strtolower($ua);
        foreach ($botPatterns as $bot) {
            if (str_contains($lowerUa, $bot)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Detect browser name
     */
    protected function detectBrowser(string $ua): string
    {
        if (empty($ua)) {
            return 'Unknown';
        }

        $lower = strtolower($ua);

        if (str_contains($lower, 'edg/') || str_contains($lower, 'edge/')) {
            return 'Microsoft Edge';
        }
        if (str_contains($lower, 'samsungbrowser')) {
            return 'Samsung Internet';
        }
        if (str_contains($lower, 'opera') || str_contains($lower, 'opr/')) {
            return 'Opera';
        }
        if (str_contains($lower, 'chrome') && !str_contains($lower, 'edg') && !str_contains($lower, 'opr')) {
            return 'Chrome';
        }
        if (str_contains($lower, 'safari') && !str_contains($lower, 'chrome')) {
            return 'Safari';
        }
        if (str_contains($lower, 'firefox')) {
            return 'Firefox';
        }
        if (str_contains($lower, 'trident') || str_contains($lower, 'msie')) {
            return 'Internet Explorer';
        }

        return 'Other';
    }

    /**
     * Detect device type: mobile, tablet, or desktop
     */
    protected function detectDevice(string $ua): string
    {
        if (empty($ua)) {
            return 'desktop';
        }

        $lower = strtolower($ua);

        if (str_contains($lower, 'ipad') || (str_contains($lower, 'android') && !str_contains($lower, 'mobile')) || str_contains($lower, 'tablet')) {
            return 'tablet';
        }

        if (
            str_contains($lower, 'mobile') ||
            str_contains($lower, 'iphone') ||
            str_contains($lower, 'ipod') ||
            str_contains($lower, 'android') ||
            str_contains($lower, 'blackberry') ||
            str_contains($lower, 'windows phone')
        ) {
            return 'mobile';
        }

        return 'desktop';
    }

    /**
     * Format referrer nicely
     */
    protected function parseReferrer(?string $referrer): ?string
    {
        if (empty($referrer)) {
            return 'Direct / None';
        }

        $parsed = parse_url($referrer);
        $host = $parsed['host'] ?? null;

        if (!$host) {
            return 'Direct / None';
        }

        // If internal referral from same host, mark direct or internal
        if ($host === request()->getHost()) {
            return 'Internal';
        }

        return $referrer;
    }
}
