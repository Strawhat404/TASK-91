<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Route as RouteModel;
use App\Models\RoutePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PackageApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;
    private User $user;
    private RouteModel $route;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create(['name' => 'Administrator', 'slug' => 'admin']);
        foreach (['packages.view', 'packages.manage'] as $p) {
            $perm = Permission::create(['name' => $p, 'slug' => $p]);
            $role->permissions()->attach($perm);
        }

        $this->user = User::create([
            'username' => 'admin', 'name' => 'Admin', 'email' => 'admin@test.com',
            'password' => Hash::make('Pass1234!@'), 'role_id' => $role->id, 'is_active' => true,
        ]);

        $this->token = 'package-test-token-padded-to-sixty-four-characters-long-here-ok!';
        ApiToken::create([
            'user_id' => $this->user->id,
            'token' => hash('sha256', $this->token),
            'expires_at' => now()->addHours(24),
        ]);

        $this->route = RouteModel::create(['name' => 'Route Alpha', 'description' => 'Test route']);
    }

    private function auth(): array
    {
        return ['Authorization' => "Bearer {$this->token}"];
    }

    public function test_create_package(): void
    {
        $response = $this->withHeaders($this->auth())
            ->postJson('/api/packages', [
                'name' => 'Package A',
                'description' => 'Test package',
                'route_ids' => [$this->route->id],
                'target_group' => 'group-1',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Package A')
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.created_by', $this->user->id)
            ->assertJsonPath('data.route_ids', [$this->route->id]);
    }

    public function test_list_packages(): void
    {
        RoutePackage::create([
            'name' => 'Pkg 1', 'status' => 'draft',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson('/api/packages');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_list_packages_filters_by_status(): void
    {
        RoutePackage::create([
            'name' => 'Draft', 'status' => 'draft',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
        ]);
        RoutePackage::create([
            'name' => 'Published', 'status' => 'published',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
            'published_by' => $this->user->id, 'published_at' => now(),
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson('/api/packages?status=draft');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Draft');
    }

    public function test_show_package(): void
    {
        $package = RoutePackage::create([
            'name' => 'Pkg Show', 'status' => 'draft',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/packages/{$package->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Pkg Show')
            ->assertJsonPath('data.id', $package->id);
    }

    public function test_update_draft_package(): void
    {
        $package = RoutePackage::create([
            'name' => 'Old Name', 'status' => 'draft',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
        ]);

        $response = $this->withHeaders($this->auth())
            ->putJson("/api/packages/{$package->id}", ['name' => 'New Name']);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'New Name');
    }

    public function test_cannot_update_published_package(): void
    {
        $package = RoutePackage::create([
            'name' => 'Published', 'status' => 'published',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
            'published_by' => $this->user->id, 'published_at' => now(),
        ]);

        $response = $this->withHeaders($this->auth())
            ->putJson("/api/packages/{$package->id}", ['name' => 'Updated']);

        $response->assertStatus(422)
            ->assertJsonPath('error', 'Invalid Transition');
    }

    public function test_publish_draft_package(): void
    {
        $package = RoutePackage::create([
            'name' => 'Publishable', 'status' => 'draft',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson("/api/packages/{$package->id}/publish");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'published')
            ->assertJsonPath('data.published_by', $this->user->id);

        $this->assertNotNull($response->json('data.published_at'));
    }

    public function test_cannot_publish_non_draft_package(): void
    {
        $package = RoutePackage::create([
            'name' => 'Already', 'status' => 'published',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
            'published_by' => $this->user->id, 'published_at' => now(),
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson("/api/packages/{$package->id}/publish");

        $response->assertStatus(422);
    }

    public function test_archive_published_package(): void
    {
        $package = RoutePackage::create([
            'name' => 'Archivable', 'status' => 'published',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
            'published_by' => $this->user->id, 'published_at' => now(),
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson("/api/packages/{$package->id}/archive");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'archived');
    }

    public function test_cannot_archive_draft_package(): void
    {
        $package = RoutePackage::create([
            'name' => 'Draft', 'status' => 'draft',
            'route_ids' => [$this->route->id], 'created_by' => $this->user->id,
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson("/api/packages/{$package->id}/archive");

        $response->assertStatus(422)
            ->assertJsonPath('error', 'Invalid Transition');
    }

    public function test_full_package_lifecycle(): void
    {
        // Create
        $createResp = $this->withHeaders($this->auth())
            ->postJson('/api/packages', [
                'name' => 'Lifecycle', 'route_ids' => [$this->route->id],
            ]);
        $createResp->assertStatus(201);
        $id = $createResp->json('data.id');

        // Update
        $this->withHeaders($this->auth())
            ->putJson("/api/packages/{$id}", ['description' => 'Updated'])
            ->assertStatus(200);

        // Publish
        $this->withHeaders($this->auth())
            ->postJson("/api/packages/{$id}/publish")
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'published');

        // Archive
        $this->withHeaders($this->auth())
            ->postJson("/api/packages/{$id}/archive")
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'archived');
    }
}
