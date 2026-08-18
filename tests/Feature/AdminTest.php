<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $candidate;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->candidate = User::factory()->create([
            'role' => 'candidate',
            'job_title' => 'Frontend Dev',
            'skills' => 'React, CSS',
        ]);

        $this->category = Category::create([
            'name' => 'Engineering',
            'slug' => 'engineering',
        ]);
    }

    public function test_candidate_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->candidate)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Admin Dashboard');
    }

    public function test_admin_can_manage_categories(): void
    {
        // Index
        $response = $this->actingAs($this->admin)->get(route('admin.categories.index'));
        $response->assertStatus(200);
        $response->assertSee('Engineering');

        // Store
        $createResponse = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'Design & UX',
            'slug' => 'design-ux',
        ]);
        $createResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Design & UX']);
    }

    public function test_admin_can_create_and_edit_jobs(): void
    {
        $jobData = [
            'title' => 'DevOps Engineer',
            'description' => 'Looking for AWS and CI/CD expert.',
            'required_skills' => 'AWS, Docker, Kubernetes',
            'category_id' => $this->category->id,
            'location' => 'Berlin',
            'work_type' => 'Remote',
            'salary' => 85000,
            'application_deadline' => now()->addDays(20)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.jobs.store'), $jobData);
        $response->assertRedirect(route('admin.jobs.index'));
        $this->assertDatabaseHas('job_listings', ['title' => 'DevOps Engineer']);

        $job = Job::where('title', 'DevOps Engineer')->first();

        $updateResponse = $this->actingAs($this->admin)->put(route('admin.jobs.update', $job->id), array_merge($jobData, [
            'salary' => 95000
        ]));
        $updateResponse->assertRedirect(route('admin.jobs.index'));
        $this->assertDatabaseHas('job_listings', ['id' => $job->id, 'salary' => 95000]);
    }

    public function test_admin_can_update_application_status(): void
    {
        $job = Job::create([
            'title' => 'Data Analyst',
            'description' => 'SQL and Python experience required.',
            'required_skills' => 'SQL, Python',
            'category_id' => $this->category->id,
            'location' => 'London',
            'work_type' => 'On-site',
            'salary' => 60000,
            'application_deadline' => now()->addDays(15),
        ]);

        $app = JobApplication::create([
            'user_id' => $this->candidate->id,
            'job_id' => $job->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.applications.update-status', $app->id), [
            'status' => 'accepted'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('job_applications', [
            'id' => $app->id,
            'status' => 'accepted',
        ]);
    }

    public function test_admin_can_view_candidates(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.candidates.index'));
        $response->assertStatus(200);
        $response->assertSee($this->candidate->name);

        $showResponse = $this->actingAs($this->admin)->get(route('admin.candidates.show', $this->candidate->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee($this->candidate->name);
        $showResponse->assertSee('Frontend Dev');
    }
}
