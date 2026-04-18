<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\AuditEvent;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuditHttpApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create(['name' => 'Administrator', 'slug' => 'admin']);
        $perm = Permission::create(['name' => 'audit.view', 'slug' => 'audit.view']);
        $role->permissions()->attach($perm);

        $this->user = User::create([
            'username' => 'admin', 'name' => 'Admin', 'email' => 'admin@test.com',
            'password' => Hash::make('Pass1234!@'), 'role_id' => $role->id, 'is_active' => true,
        ]);

        $this->token = 'audit-http-test-token-padded-to-sixty-four-characters-long-ok!!';
        ApiToken::create([
            'user_id' => $this->user->id,
            'token' => hash('sha256', $this->token),
            'expires_at' => now()->addHours(24),
        ]);

        // Seed audit events via the service for chain integrity
        $auditService = app(AuditService::class);
        $auditService->record([
            'event_type' => 'create',
            'entity_type' => 'learner',
            'entity_id' => 1,
            'actor_id' => $this->user->id,
            'changes' => ['first_name' => [null, 'Jane']],
        ]);
        $auditService->record([
            'event_type' => 'update',
            'entity_type' => 'learner',
            'entity_id' => 1,
            'actor_id' => $this->user->id,
            'changes' => ['last_name' => ['Doe', 'Smith']],
        ]);
        $auditService->record([
            'event_type' => 'create',
            'entity_type' => 'enrollment',
            'entity_id' => 10,
            'actor_id' => $this->user->id,
            'changes' => ['status' => [null, 'draft']],
        ]);
    }

    private function auth(): array
    {
        return ['Authorization' => "Bearer {$this->token}"];
    }

    public function test_list_audit_events(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/audit');

        $response->assertStatus(200);
        $this->assertGreaterThanOrEqual(3, count($response->json('data')));
    }

    public function test_list_audit_events_filters_by_entity_type(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/audit?entity_type=learner');

        $response->assertStatus(200);
        $events = $response->json('data');
        foreach ($events as $event) {
            $this->assertEquals('learner', $event['entity_type']);
        }
    }

    public function test_show_single_audit_event(): void
    {
        $event = AuditEvent::first();

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/audit/{$event->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $event->id)
            ->assertJsonPath('data.event_type', $event->event_type);
    }

    public function test_verify_chain_integrity(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/audit/verify');

        $response->assertStatus(200)
            ->assertJsonStructure(['valid', 'checked_count']);

        $this->assertTrue($response->json('valid'));
    }

    public function test_entity_trail(): void
    {
        $response = $this->withHeaders($this->auth())
            ->getJson('/api/audit/entity/learner/1');

        $response->assertStatus(200);
        $events = $response->json('data');
        $this->assertGreaterThanOrEqual(2, count($events));
        foreach ($events as $event) {
            $this->assertEquals('learner', $event['entity_type']);
            $this->assertEquals(1, $event['entity_id']);
        }
    }
}
