<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Cohort;
use App\Models\ExerciseAttempt;
use App\Models\Learner;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SecurityExercise;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExerciseApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;
    private User $user;
    private Learner $learner;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create(['name' => 'Administrator', 'slug' => 'admin']);
        foreach (['exercises.view', 'exercises.manage', 'exercises.attempt'] as $p) {
            $perm = Permission::create(['name' => $p, 'slug' => $p]);
            $role->permissions()->attach($perm);
        }

        $this->user = User::create([
            'username' => 'admin', 'name' => 'Admin', 'email' => 'admin@test.com',
            'password' => Hash::make('Pass1234!@'), 'role_id' => $role->id, 'is_active' => true,
        ]);

        $this->token = 'exercise-test-token-padded-to-sixty-four-characters-long-here-!';
        ApiToken::create([
            'user_id' => $this->user->id,
            'token' => hash('sha256', $this->token),
            'expires_at' => now()->addHours(24),
        ]);

        $this->learner = Learner::create(['first_name' => 'Jane', 'last_name' => 'Doe']);
    }

    private function auth(): array
    {
        return ['Authorization' => "Bearer {$this->token}"];
    }

    // --- Exercises ---

    public function test_create_exercise(): void
    {
        $response = $this->withHeaders($this->auth())
            ->postJson('/api/exercises', [
                'title' => 'Security Basics',
                'type' => 'quiz',
                'difficulty' => 'easy',
                'max_score' => 100,
                'passing_score' => 60,
                'is_published' => true,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'Security Basics')
            ->assertJsonPath('data.type', 'quiz')
            ->assertJsonPath('data.difficulty', 'easy');
    }

    public function test_list_exercises(): void
    {
        SecurityExercise::create([
            'title' => 'Ex 1', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson('/api/exercises');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_list_exercises_filters_by_type(): void
    {
        SecurityExercise::create(['title' => 'Quiz', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true]);
        SecurityExercise::create(['title' => 'Sim', 'type' => 'simulation', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true]);

        $response = $this->withHeaders($this->auth())
            ->getJson('/api/exercises?type=quiz');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_show_exercise(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Show Me', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/exercises/{$exercise->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.title', 'Show Me');
    }

    public function test_update_exercise(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Old Title', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);

        $response = $this->withHeaders($this->auth())
            ->putJson("/api/exercises/{$exercise->id}", ['title' => 'New Title']);

        $response->assertStatus(200)
            ->assertJsonPath('data.title', 'New Title');
    }

    // --- Cohorts ---

    public function test_create_cohort(): void
    {
        $response = $this->withHeaders($this->auth())
            ->postJson('/api/cohorts', [
                'name' => 'Cohort Alpha',
                'description' => 'First cohort',
                'is_active' => true,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Cohort Alpha');
    }

    public function test_list_cohorts(): void
    {
        Cohort::create(['name' => 'C1', 'is_active' => true]);

        $response = $this->withHeaders($this->auth())
            ->getJson('/api/cohorts');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    // --- Cohort Assignment ---

    public function test_publish_cohort_assignment(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Assign Me', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);
        $cohort = Cohort::create(['name' => 'AC', 'is_active' => true]);

        $response = $this->withHeaders($this->auth())
            ->postJson('/api/cohorts/assign', [
                'cohort_id' => $cohort->id,
                'security_exercise_id' => $exercise->id,
                'learner_ids' => [$this->learner->id],
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('assigned_count', 1);
    }

    public function test_cannot_assign_unpublished_exercise(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Unpub', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => false,
        ]);
        $cohort = Cohort::create(['name' => 'AC', 'is_active' => true]);

        $response = $this->withHeaders($this->auth())
            ->postJson('/api/cohorts/assign', [
                'cohort_id' => $cohort->id,
                'security_exercise_id' => $exercise->id,
                'learner_ids' => [$this->learner->id],
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('error', 'Exercise Not Published');
    }

    // --- Attempts ---

    public function test_start_attempt(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Attempt Me', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson('/api/attempts', [
                'security_exercise_id' => $exercise->id,
                'learner_id' => $this->learner->id,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.status', 'in_progress');
    }

    public function test_cannot_attempt_unpublished_exercise(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Hidden', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => false,
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson('/api/attempts', [
                'security_exercise_id' => $exercise->id,
                'learner_id' => $this->learner->id,
            ]);

        $response->assertStatus(422);
    }

    public function test_list_attempts(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'List', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);
        ExerciseAttempt::create([
            'security_exercise_id' => $exercise->id, 'learner_id' => $this->learner->id,
            'status' => 'in_progress', 'started_at' => now(), 'action_trail' => [],
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson('/api/attempts');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_show_attempt(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Show', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);
        $attempt = ExerciseAttempt::create([
            'security_exercise_id' => $exercise->id, 'learner_id' => $this->learner->id,
            'status' => 'in_progress', 'started_at' => now(), 'action_trail' => [],
        ]);

        $response = $this->withHeaders($this->auth())
            ->getJson("/api/attempts/{$attempt->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $attempt->id)
            ->assertJsonPath('data.status', 'in_progress');
    }

    public function test_record_action(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Action', 'type' => 'simulation', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);
        $attempt = ExerciseAttempt::create([
            'security_exercise_id' => $exercise->id, 'learner_id' => $this->learner->id,
            'status' => 'in_progress', 'started_at' => now(), 'action_trail' => [],
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson("/api/attempts/{$attempt->id}/action", [
                'action' => 'click_button',
                'data' => ['button' => 'submit'],
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('action_count', 1);
    }

    public function test_submit_attempt(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Submit Me', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60,
            'is_published' => true,
            'scoring_rules' => [
                ['type' => 'completion_bonus', 'points' => 80],
            ],
        ]);
        $attempt = ExerciseAttempt::create([
            'security_exercise_id' => $exercise->id, 'learner_id' => $this->learner->id,
            'status' => 'in_progress', 'started_at' => now(), 'action_trail' => [],
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson("/api/attempts/{$attempt->id}/submit", [
                'answers' => ['q1' => 'a'],
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'completed');

        $this->assertNotNull($response->json('data.score'));
        $this->assertNotNull($response->json('data.completed_at'));
    }

    public function test_cannot_submit_completed_attempt(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Done', 'type' => 'quiz', 'max_score' => 100, 'passing_score' => 60, 'is_published' => true,
        ]);
        $attempt = ExerciseAttempt::create([
            'security_exercise_id' => $exercise->id, 'learner_id' => $this->learner->id,
            'status' => 'completed', 'started_at' => now(), 'completed_at' => now(),
            'score' => 80, 'passed' => true, 'action_trail' => [],
        ]);

        $response = $this->withHeaders($this->auth())
            ->postJson("/api/attempts/{$attempt->id}/submit");

        $response->assertStatus(422)
            ->assertJsonPath('error', 'Invalid State');
    }

    public function test_full_attempt_lifecycle(): void
    {
        $exercise = SecurityExercise::create([
            'title' => 'Full', 'type' => 'simulation', 'max_score' => 50, 'passing_score' => 30,
            'is_published' => true,
            'scoring_rules' => [
                ['type' => 'action_bonus', 'required_actions' => ['scan', 'verify'], 'points' => 15],
                ['type' => 'completion_bonus', 'points' => 20],
            ],
        ]);

        // Start
        $startResp = $this->withHeaders($this->auth())
            ->postJson('/api/attempts', [
                'security_exercise_id' => $exercise->id,
                'learner_id' => $this->learner->id,
            ]);
        $startResp->assertStatus(201);
        $attemptId = $startResp->json('data.id');

        // Record actions
        $this->withHeaders($this->auth())
            ->postJson("/api/attempts/{$attemptId}/action", ['action' => 'scan'])
            ->assertStatus(200)
            ->assertJsonPath('action_count', 1);

        $this->withHeaders($this->auth())
            ->postJson("/api/attempts/{$attemptId}/action", ['action' => 'verify'])
            ->assertStatus(200)
            ->assertJsonPath('action_count', 2);

        // Submit
        $submitResp = $this->withHeaders($this->auth())
            ->postJson("/api/attempts/{$attemptId}/submit", ['answers' => ['q1' => 'yes']]);

        $submitResp->assertStatus(200)
            ->assertJsonPath('data.status', 'completed');

        $this->assertTrue($submitResp->json('data.passed'));
        $this->assertGreaterThanOrEqual(30, $submitResp->json('data.score'));
    }
}
