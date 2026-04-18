<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Approval;
use App\Models\Booking;
use App\Models\Enrollment;
use App\Models\FieldPlacement;
use App\Models\Learner;
use App\Models\Location;
use App\Models\Permission;
use App\Models\Resource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AnalyticsApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create(['name' => 'Administrator', 'slug' => 'admin']);
        foreach (['analytics.view', 'reports.view'] as $p) {
            $perm = Permission::create(['name' => $p, 'slug' => $p]);
            $role->permissions()->attach($perm);
        }

        $this->user = User::create([
            'username' => 'admin', 'name' => 'Admin', 'email' => 'admin@test.com',
            'password' => Hash::make('Pass1234!@'), 'role_id' => $role->id, 'is_active' => true,
        ]);

        $this->token = 'analytics-test-token-padded-to-sixty-four-characters-long-here!';
        ApiToken::create([
            'user_id' => $this->user->id,
            'token' => hash('sha256', $this->token),
            'expires_at' => now()->addHours(24),
        ]);

        // Seed test data
        $learner = Learner::create(['first_name' => 'Jane', 'last_name' => 'Doe']);
        $resource = Resource::create(['name' => 'Room A', 'type' => 'room', 'capacity' => 10]);
        $location = Location::create(['name' => 'Site A', 'latitude' => 25.0, 'longitude' => 55.0, 'type' => 'field']);

        Enrollment::create([
            'learner_id' => $learner->id, 'program_name' => 'Test',
            'status' => 'enrolled', 'max_approval_levels' => 1,
            'workflow_metadata' => ['levels' => 1, 'conditions' => []],
        ]);

        $startTime = now()->addDays(3)->startOfHour();
        Booking::create([
            'resource_id' => $resource->id, 'learner_id' => $learner->id,
            'booked_by' => $this->user->id, 'status' => 'confirmed',
            'start_time' => $startTime, 'end_time' => $startTime->copy()->addHour(),
            'version' => 1,
        ]);

        FieldPlacement::create([
            'learner_id' => $learner->id, 'location_id' => $location->id,
            'assigned_by' => $this->user->id, 'status' => 'active',
            'start_date' => now()->addDays(1),
        ]);

        Approval::create([
            'enrollment_id' => Enrollment::first()->id,
            'level' => 1, 'status' => 'pending',
        ]);
    }

    private function auth(): array
    {
        return ['Authorization' => "Bearer {$this->token}"];
    }

    public function test_overview_returns_aggregate_counts(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/analytics/overview');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'total_learners',
                    'active_enrollments',
                    'confirmed_bookings',
                    'active_placements',
                    'pending_approvals',
                ],
            ]);

        $data = $response->json('data');
        $this->assertGreaterThanOrEqual(1, $data['total_learners']);
        $this->assertGreaterThanOrEqual(1, $data['active_enrollments']);
        $this->assertGreaterThanOrEqual(1, $data['confirmed_bookings']);
        $this->assertGreaterThanOrEqual(1, $data['active_placements']);
        $this->assertGreaterThanOrEqual(1, $data['pending_approvals']);
    }

    public function test_enrollment_metrics_returns_status_breakdown(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/analytics/enrollments');

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['total', 'by_status']]);

        $this->assertGreaterThanOrEqual(1, $response->json('data.total'));
    }

    public function test_enrollment_metrics_supports_date_filter(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/analytics/enrollments?date_from=' . now()->subMonth()->toDateString() . '&date_to=' . now()->addDay()->toDateString());

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['total', 'by_status']]);
    }

    public function test_booking_metrics_returns_status_breakdown(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/analytics/bookings');

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['total', 'by_status']]);

        $this->assertGreaterThanOrEqual(1, $response->json('data.total'));
    }

    public function test_booking_metrics_supports_resource_filter(): void
    {
        $resourceId = Resource::first()->id;
        $response = $this->withHeaders($this->auth())
            ->getJson("/api/analytics/bookings?resource_id={$resourceId}");

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['total', 'by_status']]);
    }

    public function test_placement_metrics_returns_status_and_location(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/analytics/placements');

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['total', 'by_status', 'by_location']]);

        $this->assertGreaterThanOrEqual(1, $response->json('data.total'));
    }

    public function test_operational_summary_returns_pipeline_data(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/analytics/operations');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'enrollment_pipeline',
                    'booking_utilization',
                    'placement_coverage',
                    'pending_approval_queue' => ['pending', 'in_review', 'total'],
                ],
            ]);

        $bookingUtil = $response->json('data.booking_utilization');
        $this->assertArrayHasKey('confirmed', $bookingUtil);
        $this->assertArrayHasKey('provisional', $bookingUtil);

        $placementCov = $response->json('data.placement_coverage');
        $this->assertArrayHasKey('active', $placementCov);
    }
}
