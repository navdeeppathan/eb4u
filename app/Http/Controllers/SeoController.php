<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class SeoController extends Controller
{
    /**
     * Generate dynamic XML Sitemap
     */
    public function sitemap()
    {
        $baseUrl = url('/');
        $now = now()->toIso8601String();

        // 1. Static Core Public Pages
        $staticUrls = [
            [
                'loc' => $baseUrl . '/',
                'lastmod' => $now,
                'changefreq' => 'daily',
                'priority' => '1.0'
            ],
            [
                'loc' => route('catalog.index'),
                'lastmod' => $now,
                'changefreq' => 'daily',
                'priority' => '0.9'
            ],
            [
                'loc' => route('catalog.index', ['tag' => 'rent']),
                'lastmod' => $now,
                'changefreq' => 'daily',
                'priority' => '0.9'
            ],
            [
                'loc' => route('catalog.index', ['tag' => 'sell']),
                'lastmod' => $now,
                'changefreq' => 'daily',
                'priority' => '0.8'
            ],
            [
                'loc' => route('blogs.index'),
                'lastmod' => $now,
                'changefreq' => 'daily',
                'priority' => '0.9'
            ],
            [
                'loc' => route('cms.about'),
                'lastmod' => $now,
                'changefreq' => 'monthly',
                'priority' => '0.7'
            ],
            [
                'loc' => route('cms.faqs'),
                'lastmod' => $now,
                'changefreq' => 'weekly',
                'priority' => '0.7'
            ],
            [
                'loc' => route('cms.contact'),
                'lastmod' => $now,
                'changefreq' => 'monthly',
                'priority' => '0.6'
            ],
            [
                'loc' => route('pages.privacy'),
                'lastmod' => $now,
                'changefreq' => 'yearly',
                'priority' => '0.3'
            ],
            [
                'loc' => route('pages.terms'),
                'lastmod' => $now,
                'changefreq' => 'yearly',
                'priority' => '0.3'
            ],
        ];

        // 2. Active Blog Articles
        $activeBlogs = Blog::active()->orderByDesc('updated_at')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($staticUrls as $page) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($page['loc']) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $page['lastmod'] . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $page['changefreq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $page['priority'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        foreach ($activeBlogs as $blog) {
            $blogUrl = route('blogs.show', $blog->slug);
            $lastmod = ($blog->updated_at ?: ($blog->published_at ?: now()))->toIso8601String();

            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($blogUrl) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '    <changefreq>weekly</changefreq>' . "\n";
            $xml .= '    <priority>0.8</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * Dynamic robots.txt
     */
    public function robots()
    {
        $sitemapUrl = url('/sitemap.xml');

        $content = "User-agent: *\n";
        $content .= "Disallow: /admin\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /customer\n";
        $content .= "Disallow: /customer/\n";
        $content .= "Disallow: /checkout\n";
        $content .= "Disallow: /cart\n";
        $content .= "Disallow: /login\n";
        $content .= "Disallow: /register\n";
        $content .= "Disallow: /fix-analytics-blogs-migration\n";
        $content .= "Allow: /\n\n";

        $content .= "# Generative AI & LLM Crawlers (GEO / ARO explicitly permitted for public content)\n";
        $content .= "User-agent: GPTBot\nAllow: /\nDisallow: /admin/\n\n";
        $content .= "User-agent: ChatGPT-User\nAllow: /\nDisallow: /admin/\n\n";
        $content .= "User-agent: ClaudeBot\nAllow: /\nDisallow: /admin/\n\n";
        $content .= "User-agent: Claude-Web\nAllow: /\nDisallow: /admin/\n\n";
        $content .= "User-agent: PerplexityBot\nAllow: /\nDisallow: /admin/\n\n";
        $content .= "User-agent: Google-Extended\nAllow: /\nDisallow: /admin/\n\n";
        $content .= "User-agent: Applebot-Extended\nAllow: /\nDisallow: /admin/\n\n";

        $content .= "Sitemap: {$sitemapUrl}\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * Serve /llms.txt for Generative Engine Optimization
     */
    public function llmsTxt()
    {
        $siteUrl = url('/');
        $activeBlogs = Blog::active()->orderByDesc('published_at')->take(15)->get();

        $content = "# EB4U (Electric Bikes For You)\n";
        $content .= "> Britain's premier destination for electric bike sales, flexible short-term and monthly e-bike rentals, and certified cycling accessories.\n\n";

        $content .= "## Brand Identity & Core Topics\n";
        $content .= "- Website: {$siteUrl}\n";
        $content .= "- HQ Location: London / Hounslow, Greater London, United Kingdom\n";
        $content .= "- Primary Services: Electric Bike Sales, Flexible Weekly & Monthly E-Bike Rentals, Battery Safety, E-Bike Fleet Maintenance.\n";
        $content .= "- UK Regulatory Compliance: Electrically Assisted Pedal Cycles (EAPC) regulations (250W max continuous rated motor, 15.5mph electric assistance cut-off, minimum rider age 14, no tax/licence required).\n\n";

        $content .= "## Core URLs\n";
        $content .= "- Home: {$siteUrl}\n";
        $content .= "- E-Bike Catalog & Sales: " . route('catalog.index', ['tag' => 'sell']) . "\n";
        $content .= "- E-Bike Rental Service: " . route('catalog.index', ['tag' => 'rent']) . "\n";
        $content .= "- Knowledge Base & Blog: " . route('blogs.index') . "\n";
        $content .= "- Frequently Asked Questions: " . route('cms.faqs') . "\n";
        $content .= "- Contact: " . route('cms.contact') . "\n";
        $content .= "- RSS Feed: " . route('blogs.feed') . "\n\n";

        $content .= "## Published Knowledge Base & Editorial Articles\n";
        if ($activeBlogs->isEmpty()) {
            $content .= "- General E-Bike Commuter Guides and UK legal regulations available at " . route('blogs.index') . "\n";
        } else {
            foreach ($activeBlogs as $b) {
                $content .= "- [{$b->title}](" . route('blogs.show', $b->slug) . "): " . ($b->excerpt ?: 'Comprehensive UK guide and analysis.') . "\n";
            }
        }

        return response($content, 200, ['Content-Type' => 'text/markdown; charset=UTF-8']);
    }
}
