<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_is_blocked_after_60_requests_without_touching_the_database(): void
    {
        Setting::create(['site_name' => 'Test']);

        for ($i = 0; $i < 60; $i++) {
            $this->get('/login')->assertOk();
        }

        DB::enableQueryLog();
        DB::flushQueryLog();
        $this->get('/login')->assertStatus(429)->assertHeader('Retry-After');
        $this->assertCount(0, DB::getQueryLog());

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.9'])->get('/login')->assertOk();
    }

    public function test_login_and_contact_forms_are_limited_to_10_per_minute(): void
    {
        foreach (['/login', '/contact/form'] as $url) {
            for ($i = 0; $i < 10; $i++) {
                $this->post($url)->assertStatus(302);
            }
            $this->post($url)->assertStatus(429);
        }
    }

    public function test_forwarded_ips_are_only_believed_from_trusted_proxies(): void
    {
        $visit = fn (string $ip) => $this->withServerVariables(['REMOTE_ADDR' => '104.16.0.1'])
            ->withHeaders(['X-Forwarded-For' => $ip])->get('/login')->headers->get('X-RateLimit-Remaining');

        $this->assertSame('59', $visit('1.1.1.1'));
        $this->assertSame('58', $visit('2.2.2.2'));

        config(['security.trusted_proxies' => 'cloudflare']);
        $this->assertSame('59', $visit('3.3.3.3'));
        $this->assertSame('59', $visit('4.4.4.4'));
    }
}
