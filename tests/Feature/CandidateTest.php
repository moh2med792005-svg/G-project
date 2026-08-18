<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateTest extends TestCase
{
    use RefreshDatabase;

    protected User $candidate;
    protected Category $category;
    protected Job $job;

    protected function setUp(): void
    {
        parent::setUp();

        $this->candidate = User::factory()->create([
            'role' => 'candidate',
            'job_title' => 'Backend Developer',
            'skills' => 'PHP, Laravel, MySQL',
        ]);

        $this->category = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        $this->job = Job::create([
            'title' => 'Senior Laravel Developer',
            'description' => 'Great position for PHP & Laravel experts.',
            'required_skills' => 'PHP, Laravel, MySQL, Docker',
            'category_id' => $this->category->id,
            'location' => 'Remote',
            'work_type' => 'Remote',
            'salary' => 95000,
            'application_deadline' => now()->addDays(30),
        ]);
    }

    public function test_candidate_dashboard_renders_with_recommendations(): void
    {
        $response = $this->actingAs($this->candidate)->get(route('candidate.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Welcome back');
        $response->assertSee('Senior Laravel Developer');
    }

    public function test_candidate_can_view_and_update_profile(): void
    {
        $response = $this->actingAs($this->candidate)->get(route('candidate.profile.edit'));
        $response->assertStatus(200);

        $updateResponse = $this->actingAs($this->candidate)->put(route('candidate.profile.update'), [
            'name' => 'Updated Name',
            'email' => $this->candidate->email,
            'phone' => '123456789',
            'age' => 28,
            'job_title' => 'Fullstack Engineer',
            'skills' => 'PHP, Laravel, Vue.js, Tailwind',
            'profile_description' => 'Updated bio description.',
        ]);

        $updateResponse->assertRedirect(route('candidate.profile.edit'));
        $this->assertDatabaseHas('users', [
            'id' => $this->candidate->id,
            'job_title' => 'Fullstack Engineer',
            'skills' => 'PHP, Laravel, Vue.js, Tailwind',
        ]);
    }

    public function test_candidate_can_browse_and_filter_jobs(): void
    {
        $response = $this->actingAs($this->candidate)->get(route('candidate.jobs.index', [
            'category' => $this->category->id,
            'search' => 'Laravel',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Senior Laravel Developer');
    }

    public function test_candidate_can_apply_for_job(): void
    {
        $response = $this->actingAs($this->candidate)->post(route('candidate.jobs.apply', $this->job->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('job_applications', [
            'user_id' => $this->candidate->id,
            'job_id' => $this->job->id,
            'status' => 'pending',
        ]);

        $appResponse = $this->actingAs($this->candidate)->get(route('candidate.applications.index'));
        $appResponse->assertStatus(200);
        $appResponse->assertSee('Senior Laravel Developer');
    }

    public function test_candidate_cannot_apply_twice_to_same_job(): void
    {
        JobApplication::create([
            'user_id' => $this->candidate->id,
            'job_id' => $this->job->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->candidate)->post(route('candidate.jobs.apply', $this->job->id));
        $response->assertSessionHas('error');
    }
}
