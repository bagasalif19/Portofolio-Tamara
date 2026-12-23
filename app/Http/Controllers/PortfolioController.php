<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Organization;
use App\Models\PortfolioMetric;
use App\Models\PortfolioSetting;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio landing page from database records.
     */
    public function index(): View
    {
        $setting = PortfolioSetting::first();

        $profile = [
            'name' => $setting?->name ?? 'Tamara Hanum Ulinnuha, S.T.',
            'short_name' => $setting?->short_name ?? 'Tamara Hanum',
            'role' => $setting?->role ?? 'Industrial Engineer | Production & Lean Manufacturing Specialist',
            'tagline' => $setting?->tagline ?? 'Optimizing manufacturing operations, line balancing, and production flow through Lean and data-driven methodologies.',
            'current_position' => $setting?->current_position ?? '',
            'summary' => $setting?->summary ?? '',
            'location' => $setting?->location ?? 'Temanggung, Central Java, Indonesia',
            'phone' => $setting?->phone ?? '+62 822-3422-1320',
            'phone_digits' => $setting?->phone_digits ?? '6282234221320',
            'whatsapp' => $setting?->whatsapp ?? 'https://wa.me/6282234221320',
            'email' => $setting?->email ?? 'tamarahanumu@gmail.com',
            'linkedin' => $setting?->linkedin ?? 'https://www.linkedin.com/in/tamarahu',
            'portfolio' => $setting?->portfolio_url ?? 'https://canva.link/portofolio-tamara-hanum-u',
            'resume' => $setting?->resume_url ?? $setting?->portfolio_url ?? 'https://canva.link/portofolio-tamara-hanum-u',
            'cv_url' => ! empty($setting?->cv_path) ? route('portfolio.cv') : null,
            'avatar' => $setting ? $setting->avatarUrl() : asset('images/tamara_portrait.jpg'),
            'degree_badge' => $setting?->degree_badge ?? '',
            'footer_subtitle' => $setting?->footer_subtitle ?? 'Industrial Engineering & Operations Specialist · UII Alumna · Temanggung, Central Java, Indonesia',
        ];

        $metrics = PortfolioMetric::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (PortfolioMetric $metric): array => [
                'value' => $metric->value,
                'label' => $metric->label,
                'description' => $metric->description ?? '',
            ])
            ->all();

        $about = [
            'paragraphs' => $setting?->about_paragraphs ?? [],
            'hard_skills' => $setting?->hard_skills ?? [],
            'soft_skills' => $setting?->soft_skills ?? [],
        ];

        $experiences = Experience::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Experience $exp): array => [
                'role' => $exp->role,
                'company' => $exp->company,
                'period' => $exp->period,
                'location' => $exp->location ?? '',
                'bullets' => $exp->bullets ?? [],
                'tags' => $exp->tags ?? [],
            ])
            ->all();

        $projects = Project::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Project $project): array => [
                'id' => $project->slug,
                'title' => $project->title,
                'category' => $project->category,
                'year' => $project->year,
                'image' => $project->imageUrl(),
                'summary' => $project->summary,
                'description' => $project->description,
                'metrics' => $project->metrics ?? [],
                'tech' => $project->tech ?? [],
                'icon' => $project->icon ?? '📈',
            ])
            ->all();

        $education = [
            'degree' => $setting?->education_degree ?? '',
            'institution' => $setting?->education_institution ?? '',
            'period' => $setting?->education_period ?? '',
            'gpa' => $setting?->education_gpa ?? '',
            'final_project' => $setting?->education_final_project ?? '',
        ];

        $certifications = Certification::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Certification $cert): array => [
                'title' => $cert->title,
                'issuer' => $cert->issuer,
                'credential' => $cert->credential ?? '',
                'date' => $cert->date,
                'verified' => $cert->verified,
            ])
            ->all();

        $organizations = Organization::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Organization $org): array => [
                'role' => $org->role,
                'org' => $org->org,
                'period' => $org->period,
                'description' => $org->description ?? '',
            ])
            ->all();

        return view('portfolio', compact(
            'profile',
            'metrics',
            'about',
            'experiences',
            'projects',
            'education',
            'certifications',
            'organizations'
        ));
    }

    /**
     * Download the uploaded CV PDF file.
     */
    public function downloadCv(): StreamedResponse
    {
        $setting = PortfolioSetting::first();

        if (empty($setting?->cv_path) || ! Storage::disk('public')->exists($setting->cv_path)) {
            abort(404);
        }

        $slugName = Str::slug($setting->short_name ?: 'Portfolio');
        $downloadName = 'CV-'.($slugName !== '' ? $slugName : 'Resume').'.pdf';

        return Storage::disk('public')->download($setting->cv_path, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Store an incoming contact message.
     */
    public function storeContact(StoreContactMessageRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $validated['ip_address'] = $request->ip();

        ContactMessage::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent successfully! Thank you, I will get back to you shortly.',
            ]);
        }

        return back()->with('success', 'Your message has been sent successfully! Thank you, I will get back to you shortly.');
    }
}
