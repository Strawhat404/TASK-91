<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Booking;
use App\Models\Enrollment;
use App\Models\Learner;
use App\Models\Location;
use App\Models\Permission;
use App\Models\ReportDefinition;
use App\Models\Resource;
use App\Models\Role;
use App\Models\Route as RouteModel;
use App\Models\Schedule;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Covers previously uncovered CRUD/show/delete endpoints across all domains
 * to close the endpoint coverage gap.
 */
class EndpointCoverageApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;
    private User $user;
    private Learner $learner;
    private Resource $resource;
    private Location $location;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create(['name' => 'Administrator', 'slug' => 'admin']);
        $allPerms = [
            'learners.view', 'learners.create', 'learners.update',
            'bookings.view', 'bookings.create', 'bookings.update', 'bookings.cancel',
            'enrollments.view', 'enrollments.create', 'enrollments.update', 'enrollments.cancel',
            'resources.view', 'resources.manage',
            'locations.view', 'locations.manage',
            'reports.view', 'reports.manage',
            'placements.view', 'placements.manage',
        ];
        foreach ($allPerms as $p) {
            $perm = Permission::create(['name' => $p, 'slug' => $p]);
            $role->permissions()->attach($perm);
        }

        $this->user = User::create([
            'username' => 'admin', 'name' => 'Admin', 'email' => 'admin@test.com',
            'password' => Hash::make('Pass1234!@'), 'role_id' => $role->id, 'is_active' => true,
        ]);

        $this->token = 'crud-coverage-token-padded-to-sixty-four-characters-long-here-!';
        ApiToken::create([
            'user_id' => $this->user->id,
            'token' => hash('sha256', $this->token),
            'expires_at' => now()->addHours(24),
        ]);

        $this->learner = Learner::create(['first_name' => 'Jane', 'last_name' => 'Doe']);
        $this->resource = Resource::create(['name' => 'Room A', 'type' => 'room', 'capacity' => 10]);
        $this->location = Location::create([
            'name' => 'HQ', 'latitude' => 25.0, 'longitude' => 55.0, 'type' => 'office',
        ]);
    }

    private function auth(): array
    {
        return ['Authorization' => "Bearer {$this->token}"];
    }

    // --- Health ---

    public function test_health_endpoint(): void
    {
        $response = $this->getJson('/api/health');
        $response->assertStatus(200)
            ->assertJsonPath('status', 'ok');
    }

    // --- Bookings: show ---

    public function test_show_booking(): void
    {
        $startTime = now()->addDays(3)->startOfHour();
        $booking = Booking::create([
            'resource_id' => $this->resource->id,
            'learner_id' => $this->learner->id,
            'booked_by' => $this->user->id,
            'status' => 'confirmed',
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addHours(1),
            'version' => 1,
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/bookings/{$booking->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $booking->id)
            ->assertJsonPath('data.status', 'confirmed');
    }

    // --- Bookings: reschedule ---

    public function test_reschedule_booking(): void
    {
        $startTime = now()->addDays(5)->startOfHour();
        $booking = Booking::create([
            'resource_id' => $this->resource->id,
            'learner_id' => $this->learner->id,
            'booked_by' => $this->user->id,
            'status' => 'confirmed',
            'start_time' => $startTime,
            'end_time' => $startTime->copy()->addMinutes(30),
            'version' => 1,
        ]);

        $newStart = now()->addDays(6)->startOfHour();
        $response = $this->withHeaders($this->auth())
            ->putJson("/api/bookings/{$booking->id}/reschedule", [
                'start_time' => $newStart->toIso8601String(),
                'end_time' => $newStart->copy()->addMinutes(30)->toIso8601String(),
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.version', 2);
    }

    // --- Enrollments: show ---

    public function test_show_enrollment(): void
    {
        $enrollment = Enrollment::create([
            'learner_id' => $this->learner->id,
            'program_name' => 'Test Program',
            'status' => 'draft',
            'max_approval_levels' => 1,
            'last_actor_id' => $this->user->id,
            'workflow_metadata' => ['levels' => 1, 'conditions' => []],
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/enrollments/{$enrollment->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $enrollment->id)
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonStructure(['workflow']);
    }

    // --- Enrollments: refund ---

    public function test_refund_ineligible_enrollment(): void
    {
        $enrollment = Enrollment::create([
            'learner_id' => $this->learner->id,
            'program_name' => 'Test',
            'status' => 'draft',
            'max_approval_levels' => 1,
            'last_actor_id' => $this->user->id,
            'workflow_metadata' => ['levels' => 1, 'conditions' => []],
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson("/api/enrollments/{$enrollment->id}/refund");

        // Draft enrollments are not eligible for refund
        $response->assertStatus(422);
    }

    // --- Locations: list, update, delete, nearby, geofence ---

    public function test_list_locations(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/locations');

        $response->assertStatus(200);
    }

    public function test_update_location(): void
    {
        $response = $this->withHeaders($this->auth())
            ->putJson("/api/locations/{$this->location->id}", [
                'name' => 'Updated HQ',
            ]);

        $response->assertStatus(200);
        $this->assertEquals('Updated HQ', Location::find($this->location->id)->name);
    }

    public function test_delete_location(): void
    {
        $response = $this->withHeaders($this->auth())
            ->deleteJson("/api/locations/{$this->location->id}");

        $response->assertStatus(200);
    }

    public function test_nearby_locations(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/locations/nearby?latitude=25.0&longitude=55.0&radius=10');

        $response->assertStatus(200);
    }

    public function test_geofence_check(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson("/api/locations/{$this->location->id}/geofence?latitude=25.0001&longitude=55.0001");

        $response->assertStatus(200);
    }

    // --- Resources: show ---

    public function test_show_resource(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson("/api/resources/{$this->resource->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Room A');
    }

    // --- Schedules: list, show, update, delete ---

    public function test_list_schedules(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/schedules');

        $response->assertStatus(200);
    }

    public function test_show_schedule(): void
    {
        $schedule = Schedule::create([
            'resource_id' => $this->resource->id,
            'date' => now()->addDays(1)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'is_active' => true,
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/schedules/{$schedule->id}");

        $response->assertStatus(200);
    }

    public function test_update_schedule(): void
    {
        $schedule = Schedule::create([
            'resource_id' => $this->resource->id,
            'date' => now()->addDays(1)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'is_active' => true,
        ]);

        $response = $this->withHeaders($this->auth())
            ->putJson("/api/schedules/{$schedule->id}", [
                'start_time' => '08:00:00',
            ]);

        $response->assertStatus(200);
    }

    public function test_delete_schedule(): void
    {
        $schedule = Schedule::create([
            'resource_id' => $this->resource->id,
            'date' => now()->addDays(1)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'is_active' => true,
        ]);

        $response = $this->withHeaders($this->auth())
            ->deleteJson("/api/schedules/{$schedule->id}");

        $response->assertStatus(200);
    }

    // --- Routes: list, show, delete ---

    public function test_list_routes(): void
    {
        RouteModel::create(['name' => 'Route A', 'description' => 'Test']);

        $response = $this->withHeaders($this->auth())
            ->getJson('/api/routes');

        $response->assertStatus(200);
    }

    public function test_show_route(): void
    {
        $route = RouteModel::create(['name' => 'Route B', 'description' => 'Detail']);

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/routes/{$route->id}");

        $response->assertStatus(200);
    }

    public function test_delete_route(): void
    {
        $route = RouteModel::create(['name' => 'Route Del', 'description' => 'Del']);

        $response = $this->withHeaders($this->auth())
            ->deleteJson("/api/routes/{$route->id}");

        $response->assertStatus(200);
    }

    // --- Reports: show, update, delete ---

    public function test_show_report(): void
    {
        $report = ReportDefinition::create([
            'name' => 'Test Report',
            'type' => 'enrollment_summary',
            'filters' => ['status' => 'enrolled'],
            'columns' => ['learner_name', 'status'],
            'export_formats' => ['csv'],
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/reports/{$report->id}");

        $response->assertStatus(200);
    }

    public function test_update_report(): void
    {
        $report = ReportDefinition::create([
            'name' => 'Old Report',
            'type' => 'enrollment_summary',
            'filters' => [],
            'columns' => ['learner_name'],
            'export_formats' => ['csv'],
        ]);

        $response = $this->withHeaders($this->auth())
            ->putJson("/api/reports/{$report->id}", [
                'name' => 'New Report',
            ]);

        $response->assertStatus(200);
    }

    public function test_delete_report(): void
    {
        $report = ReportDefinition::create([
            'name' => 'Del Report',
            'type' => 'enrollment_summary',
            'filters' => [],
            'columns' => ['learner_name'],
            'export_formats' => ['csv'],
        ]);

        $response = $this->withHeaders($this->auth())
            ->deleteJson("/api/reports/{$report->id}");

        $response->assertStatus(200);
    }

    // --- Approvals: list ---

    public function test_list_approvals(): void
    {
        $enrollment = Enrollment::create([
            'learner_id' => $this->learner->id,
            'program_name' => 'Test',
            'status' => 'under_review',
            'max_approval_levels' => 1,
            'current_approval_level' => 1,
            'workflow_metadata' => ['levels' => 1, 'conditions' => []],
        ]);

        \App\Models\Approval::create([
            'enrollment_id' => $enrollment->id,
            'level' => 1, 'status' => 'pending',
        ]);

        // Need enrollments.approve permission
        $approveP = Permission::create(['name' => 'enrollments.approve', 'slug' => 'enrollments.approve']);
        $this->user->role->permissions()->attach($approveP);

        $response = $this->withHeaders($this->auth())
            ->getJson('/api/approvals');

        $response->assertStatus(200);
    }

    // --- Placements: update ---

    public function test_update_placement(): void
    {
        $placement = \App\Models\FieldPlacement::create([
            'learner_id' => $this->learner->id,
            'location_id' => $this->location->id,
            'assigned_by' => $this->user->id,
            'status' => 'pending',
            'start_date' => now()->addDays(1),
        ]);

        $response = $this->withHeaders($this->auth())
            ->putJson("/api/placements/{$placement->id}", [
                'status' => 'active',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'active');
    }

    // --- Placements: list ---

    public function test_list_placements(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/placements');

        $response->assertStatus(200);
    }
}
