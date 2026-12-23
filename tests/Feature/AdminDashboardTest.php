<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Organization;
use App\Models\PortfolioMetric;
use App\Models\PortfolioSetting;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PortfolioSeeder::class);
        $this->owner = User::firstOrFail();
    }

    public function test_guests_are_redirected_to_login_and_register_route_does_not_exist(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.profile.edit'))->assertRedirect(route('login'));
        $this->get('/register')->assertNotFound();
    }

    public function test_owner_can_login_and_logout(): void
    {
        $this->get(route('login'))->assertOk();

        $this->post(route('login.attempt'), [
            'email' => $this->owner->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => $this->owner->email,
            'password' => env('ADMIN_PASSWORD', 'Tamara2025!'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->owner);

        $this->post(route('logout'))->assertRedirect(route('portfolio.index'));
        $this->assertGuest();
    }

    public function test_owner_can_update_profile_and_upload_avatar(): void
    {
        Storage::fake('public');

        $avatar = UploadedFile::fake()->image('new-avatar.jpg', 400, 500);

        $response = $this->actingAs($this->owner)->put(route('admin.profile.update'), [
            'name' => 'Tamara Hanum Updated',
            'short_name' => 'Tamara H.',
            'role' => 'Senior Production Engineer',
            'location' => 'Yogyakarta, Indonesia',
            'phone' => '+62 812-0000-1111',
            'email' => 'tamarahanumu@gmail.com',
            'education_degree' => 'S.T. Industrial Engineering',
            'avatar' => $avatar,
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('success');

        $setting = PortfolioSetting::firstOrFail();
        $this->assertSame('Tamara Hanum Updated', $setting->name);
        $this->assertSame('6281200001111', $setting->phone_digits);
        Storage::disk('public')->assertExists($setting->avatar_path);

        $this->get(route('portfolio.index'))
            ->assertOk()
            ->assertSee('Tamara Hanum Updated')
            ->assertSee('Senior Production Engineer');
    }

    public function test_owner_can_update_about_and_skills(): void
    {
        $response = $this->actingAs($this->owner)->put(route('admin.about.update'), [
            'about_paragraphs' => ['Updated intro paragraph.', 'Second paragraph.'],
            'skill_groups' => [
                ['category' => 'Lean Tools', 'items' => 'VSM, Kaizen, Kanban'],
            ],
            'soft_skills_text' => "Leadership\nProblem Solving",
        ]);

        $response->assertRedirect(route('admin.about.edit'));

        $setting = PortfolioSetting::firstOrFail();
        $this->assertSame(['Updated intro paragraph.', 'Second paragraph.'], $setting->about_paragraphs);
        $this->assertSame(['Lean Tools' => ['VSM', 'Kaizen', 'Kanban']], $setting->hard_skills);
        $this->assertSame(['Leadership', 'Problem Solving'], $setting->soft_skills);
    }

    public function test_owner_can_manage_metrics(): void
    {
        $this->actingAs($this->owner)
            ->post(route('admin.metrics.store'), [
                'value' => '99%',
                'label' => 'On-Time Delivery',
                'description' => 'Export schedule compliance',
                'sort_order' => 5,
            ])
            ->assertRedirect(route('admin.metrics.index'));

        $metric = PortfolioMetric::where('label', 'On-Time Delivery')->firstOrFail();

        $this->actingAs($this->owner)
            ->put(route('admin.metrics.update', $metric), [
                'value' => '99.5%',
                'label' => 'On-Time Delivery',
                'description' => 'Updated description',
                'sort_order' => 5,
            ])
            ->assertRedirect(route('admin.metrics.index'));

        $this->assertDatabaseHas('portfolio_metrics', [
            'id' => $metric->id,
            'value' => '99.5%',
        ]);

        $this->actingAs($this->owner)
            ->delete(route('admin.metrics.destroy', $metric))
            ->assertRedirect(route('admin.metrics.index'));

        $this->assertDatabaseMissing('portfolio_metrics', ['id' => $metric->id]);
    }

    public function test_owner_can_manage_experiences(): void
    {
        $this->actingAs($this->owner)
            ->post(route('admin.experiences.store'), [
                'role' => 'Lean Engineer',
                'company' => 'PT Global Manufacturing',
                'period' => 'Jan 2026 – Present',
                'location' => 'Semarang',
                'bullets_text' => "- Reduced cycle time by 20%\n- Led Kaizen workshop",
                'tags_text' => 'Lean, #Kaizen',
                'sort_order' => 0,
            ])
            ->assertRedirect(route('admin.experiences.index'));

        $experience = Experience::where('company', 'PT Global Manufacturing')->firstOrFail();
        $this->assertSame(['Reduced cycle time by 20%', 'Led Kaizen workshop'], $experience->bullets);
        $this->assertSame(['#Lean', '#Kaizen'], $experience->tags);

        $this->actingAs($this->owner)
            ->delete(route('admin.experiences.destroy', $experience))
            ->assertRedirect(route('admin.experiences.index'));

        $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
    }

    public function test_owner_can_manage_projects_with_image_upload(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('project.png', 800, 600);

        $this->actingAs($this->owner)
            ->post(route('admin.projects.store'), [
                'title' => 'Automated Line Balancing Dashboard',
                'category' => 'Industrial Analytics',
                'year' => '2026',
                'icon' => '📊',
                'summary' => 'Real-time line balancing tracker.',
                'description' => 'Built a live dashboard to track takt time and cycle time.',
                'metrics' => [
                    ['label' => 'Cycle Time', 'val' => '-12%'],
                ],
                'tech_text' => 'Excel, Power BI, SAP',
                'sort_order' => 0,
                'image' => $image,
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::where('title', 'Automated Line Balancing Dashboard')->firstOrFail();
        Storage::disk('public')->assertExists($project->image_path);

        $this->actingAs($this->owner)
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        Storage::disk('public')->assertMissing($project->image_path);
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_owner_can_manage_certifications_and_organizations(): void
    {
        $this->actingAs($this->owner)
            ->post(route('admin.certifications.store'), [
                'title' => 'Lean Six Sigma Green Belt',
                'issuer' => 'ASQ',
                'credential' => 'DMAIC & Process Capability',
                'date' => '2026',
            ])
            ->assertRedirect(route('admin.credentials.index'));

        $cert = Certification::where('title', 'Lean Six Sigma Green Belt')->firstOrFail();

        $this->actingAs($this->owner)
            ->delete(route('admin.certifications.destroy', $cert))
            ->assertRedirect(route('admin.credentials.index'));

        $this->actingAs($this->owner)
            ->post(route('admin.organizations.store'), [
                'role' => 'Head of Operations',
                'org' => 'IE Alumni Network',
                'period' => '2025 – Present',
                'description' => 'Coordinating industry sharing sessions.',
            ])
            ->assertRedirect(route('admin.credentials.index'));

        $org = Organization::where('org', 'IE Alumni Network')->firstOrFail();

        $this->actingAs($this->owner)
            ->delete(route('admin.organizations.destroy', $org))
            ->assertRedirect(route('admin.credentials.index'));

        $this->assertDatabaseMissing('organizations', ['id' => $org->id]);
    }

    public function test_owner_can_manage_contact_messages_and_account_password(): void
    {
        $message = ContactMessage::create([
            'name' => 'Recruiter',
            'email' => 'hr@company.com',
            'subject' => 'Interview Invitation',
            'message' => 'We would love to invite you for an interview.',
        ]);

        $this->actingAs($this->owner)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Interview Invitation');

        $this->actingAs($this->owner)
            ->patch(route('admin.messages.toggle-read', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($this->owner)
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);

        $this->actingAs($this->owner)
            ->put(route('admin.account.update'), [
                'name' => $this->owner->name,
                'email' => $this->owner->email,
                'current_password' => env('ADMIN_PASSWORD', 'Tamara2025!'),
                'password' => 'NewSecurePass2026!',
                'password_confirmation' => 'NewSecurePass2026!',
            ])
            ->assertRedirect(route('admin.account.edit'));

        $this->assertTrue(Hash::check('NewSecurePass2026!', $this->owner->fresh()->password));
    }

    public function test_owner_can_upload_download_and_remove_cv_pdf(): void
    {
        Storage::fake('public');

        $this->get(route('portfolio.cv'))->assertNotFound();

        $invalidFile = UploadedFile::fake()->create('resume.txt', 10, 'text/plain');
        $this->actingAs($this->owner)
            ->put(route('admin.profile.update'), [
                'name' => 'Tamara Hanum Ulinnuha, S.T.',
                'short_name' => 'Tamara Hanum',
                'role' => 'Industrial Engineer',
                'cv' => $invalidFile,
            ])
            ->assertSessionHasErrors('cv');

        $pdf = UploadedFile::fake()->create('tamara-cv.pdf', 120, 'application/pdf');
        $this->actingAs($this->owner)
            ->put(route('admin.profile.update'), [
                'name' => 'Tamara Hanum Ulinnuha, S.T.',
                'short_name' => 'Tamara Hanum',
                'role' => 'Industrial Engineer',
                'cv' => $pdf,
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $setting = PortfolioSetting::firstOrFail();
        $this->assertNotNull($setting->cv_path);
        Storage::disk('public')->assertExists($setting->cv_path);

        $this->get(route('portfolio.index'))
            ->assertOk()
            ->assertSee('Download CV (PDF)');

        $this->get(route('portfolio.cv'))
            ->assertOk()
            ->assertDownload('CV-tamara-hanum.pdf');

        $oldPath = $setting->cv_path;

        $this->actingAs($this->owner)
            ->put(route('admin.profile.update'), [
                'name' => 'Tamara Hanum Ulinnuha, S.T.',
                'short_name' => 'Tamara Hanum',
                'role' => 'Industrial Engineer',
                'remove_cv' => '1',
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $this->assertNull($setting->fresh()->cv_path);
        Storage::disk('public')->assertMissing($oldPath);
        $this->get(route('portfolio.cv'))->assertNotFound();
    }
}
