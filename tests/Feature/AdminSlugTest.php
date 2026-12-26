<?php

namespace Tests\Feature;

use App\Models\About;
use App\Models\PrivacyPolicy;
use App\Models\Services;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\TermsCondition;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminSlugTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::create(['site_name' => 'Test']);
    }

    public function test_every_admin_route_requires_login(): void
    {
        $count = 0;
        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'manage')) {
                continue;
            }
            $this->assertContains('auth', $route->gatherMiddleware(), $route->uri());
            $count++;
        }
        $this->assertGreaterThan(40, $count);
        $this->get('/manage/pages')->assertRedirect('/login');
    }

    public function test_slugs_are_unique_and_survive_title_edits(): void
    {
        $a = Services::create(['title' => 'Haulage & Logistics']);
        $b = Services::create(['title' => 'Haulage & Logistics']);
        $a->update(['title' => 'Something else']);

        $this->assertSame('haulage-logistics', $a->fresh()->slug);
        $this->assertSame('haulage-logistics-2', $b->slug);
        $this->assertSame('slider', Slider::create([])->slug);
    }

    public function test_admin_can_list_edit_update_and_delete_by_slug(): void
    {
        $this->actingAs(User::factory()->create());

        $cases = [
            [Services::create(['title' => 'One', 'contents' => 'x']), '/manage/pages', '/manage/pages/edit/', '/manage/pages/update/', '/manage/pages/delete/', ['title' => 'New']],
            [About::create(['title' => 'One', 'contents' => 'x']), '/manage/blog', '/manage/blog/edit/', '/manage/blog/update/', '/manage/blog/delete/', ['title' => 'New']],
            [Slider::create(['title' => 'One']), '/manage/settings/sliders/index', '/manage/settings/sliders/edit/', '/manage/settings/sliders/update/', '/manage/settings/sliders/delete/', ['title' => 'New']],
            [Testimonial::create(['name' => 'One', 'content' => 'x']), '/manage/settings/testimonias', '/manage/settings/edit/testimonial/', '/manage/settings/update/testimonial/', '/manage/settings/delete/testimonial/', ['name' => 'New']],
            [PrivacyPolicy::create(['content' => 'x']), '/manage/website/settings/privacypolicy', '/manage/website/settings/edit/privacypolicy/', '/manage/website/update/privacypolicy/', '/manage/website/delete/privacypolicy/', ['content' => 'New']],
            [TermsCondition::create([]), '/manage/website/settings/terms/conditions', '/manage/website/edit/termsConditions/', '/manage/website/update/termsConditions/', '/manage/website/delete/termsConditions/', ['content' => 'New']],
        ];

        foreach ($cases as [$model, $index, $edit, $update, $delete, $data]) {
            $slug = $model->slug;
            $this->get($index)->assertOk()->assertSee($edit.$slug, false)->assertSee($delete.$slug, false);
            $this->get($edit.$slug)->assertOk()->assertSee($update.$slug, false);
            $this->get($edit.'no-such-slug')->assertNotFound();
            $this->post($update.$slug, $data)->assertRedirect();
            $this->assertContains('New', $model->fresh()->getAttributes(), $update);
            $this->get($delete.$slug)->assertStatus(405);
            $this->assertNotNull($model->fresh());
            $this->delete($delete.$slug)->assertRedirect();
            $this->assertNull($model->fresh(), $delete);
        }
    }

    public function test_migration_fills_slugs_for_existing_rows(): void
    {
        $migration = require database_path('migrations/2026_12_26_000000_add_slug_to_content_tables.php');
        $migration->down();
        $this->assertFalse(Schema::hasColumn('services', 'slug'));

        DB::table('services')->insert([['title' => 'Same'], ['title' => 'Same'], ['title' => null]]);
        DB::table('privacy_policies')->insert(['content' => 'x']);
        $migration->up();

        $this->assertSame(['same', 'same-2', 'service'], DB::table('services')->orderBy('id')->pluck('slug')->all());
        $this->assertSame('privacy-policy', DB::table('privacy_policies')->value('slug'));
    }
}
