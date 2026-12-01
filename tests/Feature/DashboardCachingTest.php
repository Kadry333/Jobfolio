<?php

namespace Tests\Feature;

use App\Enums\JobContactStatus;
use App\Enums\TrackedJobStatus;
use App\Models\Cv;
use App\Models\JobContact;
use App\Models\JobReminder;
use App\Models\TrackedJob;
use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardCachingTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_caches_payload_on_miss_and_serves_from_cache_on_hit(): void
    {
        $user = User::factory()->create();
        $cv = Cv::factory()->create(['user_id' => $user->id]);
        $job = TrackedJob::factory()->create([
            'user_id' => $user->id,
            'cv_id' => $cv->id,
            'status' => TrackedJobStatus::Applied->value,
        ]);
        JobContact::factory()->create(['job_id' => $job->id]);
        JobReminder::factory()->create([
            'job_id' => $job->id,
            'status' => 'pending',
            'scheduled_at' => now()->addDay(),
        ]);

        $cacheKey = DashboardService::cacheKey($user->id);
        $this->assertFalse(Cache::has($cacheKey));

        $service = app(DashboardService::class);

        DB::enableQueryLog();
        $firstPayload = $service->getDashboardData($user);
        $missQueryCount = count(DB::getQueryLog());
        DB::flushQueryLog();

        $this->assertTrue(Cache::has($cacheKey));
        $this->assertGreaterThan(0, $missQueryCount);

        $secondPayload = $service->getDashboardData($user);
        $hitQueryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame(0, $hitQueryCount);
        $this->assertSame($firstPayload, $secondPayload);
    }

    public function test_dashboard_cache_expires_after_configured_ttl(): void
    {
        config(['cache.dashboard_ttl' => 15]);

        $user = User::factory()->create();
        $cacheKey = DashboardService::cacheKey($user->id);

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->assertTrue(Cache::has($cacheKey));

        $this->travel(16)->minutes();

        $this->assertFalse(Cache::has($cacheKey));
    }

    public function test_dashboard_preserves_response_structure_on_miss_and_hit(): void
    {
        $user = User::factory()->create();
        $cv = Cv::factory()->create(['user_id' => $user->id]);
        $job = TrackedJob::factory()->create([
            'user_id' => $user->id,
            'cv_id' => $cv->id,
            'status' => TrackedJobStatus::Interview->value,
        ]);
        JobContact::factory()->create(['job_id' => $job->id]);
        JobReminder::factory()->create([
            'job_id' => $job->id,
            'status' => 'pending',
            'scheduled_at' => now()->addDays(2),
        ]);

        $assertDashboardStructure = fn ($page) => $page
            ->component('Dashboard')
            ->has('stats', fn ($stats) => $stats
                ->where('total', 1)
                ->where('willApply', 0)
                ->where('applied', 0)
                ->where('interview', 1)
                ->where('interviews', 1)
                ->where('noResponse', 0)
                ->where('offer', 0)
                ->where('offers', 0)
                ->where('rejected', 0)
                ->where('pendingReminders', 1)
            )
            ->has('recentJobs', 1, fn ($recentJob) => $recentJob
                ->where('id', $job->id)
                ->has('cv')
                ->has('contacts', 1)
                ->has('reminder')
                ->etc()
            )
            ->has('cvs', 1, fn ($cvProp) => $cvProp
                ->where('id', $cv->id)
                ->where('name', $cv->name)
                ->where('file_path', $cv->file_path)
            )
            ->has('upcomingReminders', 1)
            ->where('statuses', TrackedJobStatus::values());

        // Cache miss
        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia($assertDashboardStructure);

        $this->assertTrue(Cache::has(DashboardService::cacheKey($user->id)));

        // Cache hit
        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia($assertDashboardStructure);
    }

    public function test_tracked_job_create_update_and_delete_invalidate_dashboard_cache(): void
    {
        $user = User::factory()->create();
        $cacheKey = DashboardService::cacheKey($user->id);

        // Warm cache
        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('stats.total', 0));
        $this->assertTrue(Cache::has($cacheKey));

        // Create
        $this->actingAs($user)->post(route('jobs.store'), [
            'jobTitle' => 'Backend Engineer',
            'companyName' => 'Stripe',
            'status' => TrackedJobStatus::Applied->value,
            'cv_selection' => 'none',
        ])->assertRedirect(route('jobs.index'));

        $this->assertFalse(Cache::has($cacheKey));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('stats.total', 1)
                ->where('stats.applied', 1)
                ->where('recentJobs.0.jobTitle', 'Backend Engineer')
            );
        $this->assertTrue(Cache::has($cacheKey));

        $job = TrackedJob::where('user_id', $user->id)->firstOrFail();

        // Update
        $this->actingAs($user)->put(route('jobs.update', $job), [
            'jobTitle' => 'Senior Backend Engineer',
            'companyName' => 'Stripe',
            'status' => TrackedJobStatus::Interview->value,
        ])->assertRedirect();

        $this->assertFalse(Cache::has($cacheKey));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('stats.applied', 0)
                ->where('stats.interview', 1)
                ->where('recentJobs.0.jobTitle', 'Senior Backend Engineer')
            );
        $this->assertTrue(Cache::has($cacheKey));

        // Delete
        $this->actingAs($user)->delete(route('jobs.destroy', $job))
            ->assertRedirect(route('jobs.index'));

        $this->assertFalse(Cache::has($cacheKey));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('stats.total', 0)
                ->has('recentJobs', 0)
            );
    }

    public function test_cv_upload_and_delete_invalidate_dashboard_cache_but_set_default_does_not(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['default_cv_id' => null]);
        $existingCv = Cv::factory()->create(['user_id' => $user->id, 'name' => 'Initial CV']);
        $cacheKey = DashboardService::cacheKey($user->id);

        // Warm cache
        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->has('cvs', 1));
        $this->assertTrue(Cache::has($cacheKey));

        // Setting default CV does not affect dashboard payload, so cache stays warm
        $this->actingAs($user)->patch(route('cvs.default', $existingCv))
            ->assertRedirect();
        $this->assertTrue(Cache::has($cacheKey));

        // Uploading a new CV invalidates cache
        $this->actingAs($user)->post(route('cvs.store'), [
            'cv_file' => UploadedFile::fake()->create('second.pdf', 100, 'application/pdf'),
            'name' => 'Second CV',
        ])->assertRedirect();

        $this->assertFalse(Cache::has($cacheKey));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('cvs', 2)
                ->where('cvs.0.name', 'Second CV')
            );
        $this->assertTrue(Cache::has($cacheKey));

        // Deleting a CV invalidates cache
        $this->actingAs($user)->delete(route('cvs.destroy', $existingCv))
            ->assertRedirect();

        $this->assertFalse(Cache::has($cacheKey));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('cvs', 1)
                ->where('cvs.0.name', 'Second CV')
            );
    }

    public function test_job_contact_create_update_and_delete_invalidate_dashboard_cache(): void
    {
        $user = User::factory()->create();
        $job = TrackedJob::factory()->create(['user_id' => $user->id]);
        $cacheKey = DashboardService::cacheKey($user->id);

        // Warm cache
        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->has('recentJobs.0.contacts', 0));
        $this->assertTrue(Cache::has($cacheKey));

        // Create contact
        $this->actingAs($user)->post(route('jobs.contacts.store', $job), [
            'name' => 'Jane Recruiter',
            'email' => 'jane@example.com',
            'status' => JobContactStatus::WillContact->value,
        ])->assertRedirect();

        $this->assertFalse(Cache::has($cacheKey));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('recentJobs.0.contacts', 1)
                ->where('recentJobs.0.contacts.0.name', 'Jane Recruiter')
            );
        $this->assertTrue(Cache::has($cacheKey));

        $contact = JobContact::where('job_id', $job->id)->firstOrFail();

        // Update contact
        $this->actingAs($user)->put(route('contacts.update', $contact), [
            'name' => 'Jane Lead',
            'email' => 'jane@example.com',
            'status' => JobContactStatus::Replied->value,
        ])->assertRedirect();

        $this->assertFalse(Cache::has($cacheKey));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('recentJobs.0.contacts.0.name', 'Jane Lead')
            );
        $this->assertTrue(Cache::has($cacheKey));

        // Delete contact
        $this->actingAs($user)->delete(route('contacts.destroy', $contact))
            ->assertRedirect();

        $this->assertFalse(Cache::has($cacheKey));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('recentJobs.0.contacts', 0)
            );
    }

    public function test_dashboard_cache_is_isolated_between_users(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        TrackedJob::factory()->create([
            'user_id' => $userB->id,
            'jobTitle' => 'User B Role',
        ]);

        // Warm both users' caches
        $this->actingAs($userA)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('stats.total', 0));

        $this->actingAs($userB)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('stats.total', 1)
                ->where('recentJobs.0.jobTitle', 'User B Role')
            );

        $keyA = DashboardService::cacheKey($userA->id);
        $keyB = DashboardService::cacheKey($userB->id);

        $this->assertTrue(Cache::has($keyA));
        $this->assertTrue(Cache::has($keyB));

        // Mutate User A's data
        $this->actingAs($userA)->post(route('jobs.store'), [
            'jobTitle' => 'User A Role',
            'companyName' => 'Acme',
            'status' => TrackedJobStatus::WillApply->value,
            'cv_selection' => 'none',
        ])->assertRedirect(route('jobs.index'));

        // User A's cache is invalidated; User B's cache remains untouched
        $this->assertFalse(Cache::has($keyA));
        $this->assertTrue(Cache::has($keyB));

        $this->actingAs($userA)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('stats.total', 1)
                ->where('recentJobs.0.jobTitle', 'User A Role')
            );
    }
}
