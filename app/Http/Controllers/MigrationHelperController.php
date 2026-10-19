<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class MigrationHelperController extends Controller
{
    /**
     * Safe, idempotent 1-click migration endpoint for shared hosting / live environments
     */
    public function fixAnalyticsAndBlogs(Request $request)
    {
        $expectedKey = env('MIGRATION_KEY', 'eb4u_migration_secure_2026');
        $providedKey = $request->query('key');

        if (!$providedKey || $providedKey !== $expectedKey) {
            return response(
                "Access Denied: Invalid or missing migration secret key.\n\n" .
                "Usage: " . url('/fix-analytics-blogs-migration?key=' . $expectedKey) . "\n" .
                "Set MIGRATION_KEY in your .env file or use the secure key above.",
                403,
                ['Content-Type' => 'text/plain']
            );
        }

        $logs = [];
        $logs[] = "==================================================";
        $logs[] = "  EB4U SAFE 1-CLICK DATABASE SETUP ROUTE";
        $logs[] = "==================================================";
        $logs[] = "Environment: " . app()->environment();
        $logs[] = "Timestamp: " . now()->toDateTimeString();
        $logs[] = "";

        // 1. Check & Create analytics_visitors table
        try {
            if (Schema::hasTable('analytics_visitors')) {
                $logs[] = "[SKIP] Table 'analytics_visitors' ALREADY EXISTS. No changes made.";
            } else {
                Schema::create('analytics_visitors', function (Blueprint $table) {
                    $table->id();
                    $table->string('ip_address', 45)->index();
                    $table->string('browser', 100)->nullable()->index();
                    $table->string('device_type', 50)->default('desktop')->index();
                    $table->string('page_url', 1000);
                    $table->string('referrer_url', 1000)->nullable();
                    $table->date('visit_date')->index();
                    $table->boolean('is_unique_for_day')->default(false)->index();
                    $table->text('user_agent')->nullable();
                    $table->timestamps();

                    $table->index(['ip_address', 'visit_date'], 'analytics_visitors_ip_visit_date_composite');
                });
                $logs[] = "[SUCCESS] Table 'analytics_visitors' CREATED SUCCESSFULLY with all indexes.";
            }
        } catch (\Throwable $e) {
            $logs[] = "[ERROR] Failed creating 'analytics_visitors': " . $e->getMessage();
        }

        // 2. Check & Create blogs table
        try {
            if (Schema::hasTable('blogs')) {
                $logs[] = "[SKIP] Table 'blogs' ALREADY EXISTS. No changes made.";
            } else {
                Schema::create('blogs', function (Blueprint $table) {
                    $table->id();
                    $table->string('title', 255);
                    $table->string('slug', 255)->unique();
                    $table->string('featured_image', 500)->nullable();
                    $table->string('featured_image_alt', 255)->nullable();
                    $table->text('excerpt')->nullable();
                    $table->longText('content');
                    $table->string('status', 20)->default('active')->index();
                    $table->unsignedBigInteger('author_id')->nullable()->index();
                    $table->timestamp('published_at')->nullable()->index();
                    $table->string('meta_title', 255)->nullable();
                    $table->text('meta_description')->nullable();
                    $table->string('focus_keyword', 255)->nullable();
                    $table->json('faq_json')->nullable();
                    $table->json('key_takeaways')->nullable();
                    $table->integer('reading_time')->default(1);
                    $table->string('canonical_url', 500)->nullable();
                    $table->timestamps();
                });
                $logs[] = "[SUCCESS] Table 'blogs' CREATED SUCCESSFULLY with all columns and indexes.";
            }
        } catch (\Throwable $e) {
            $logs[] = "[ERROR] Failed creating 'blogs': " . $e->getMessage();
        }

        $logs[] = "";
        $logs[] = "==================================================";
        $logs[] = "Setup completed safely. All other existing tables remain 100% untouched.";
        $logs[] = "IMPORTANT: For production security, please disable or remove this route after running.";
        $logs[] = "==================================================";

        return response(implode("\n", $logs), 200, ['Content-Type' => 'text/plain']);
    }
}
