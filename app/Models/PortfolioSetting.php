<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PortfolioSetting extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'short_name',
        'role',
        'tagline',
        'current_position',
        'summary',
        'location',
        'phone',
        'phone_digits',
        'whatsapp',
        'email',
        'linkedin',
        'portfolio_url',
        'resume_url',
        'cv_path',
        'avatar_path',
        'degree_badge',
        'footer_subtitle',
        'about_paragraphs',
        'hard_skills',
        'soft_skills',
        'education_degree',
        'education_institution',
        'education_period',
        'education_gpa',
        'education_final_project',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'about_paragraphs' => 'array',
            'hard_skills' => 'array',
            'soft_skills' => 'array',
        ];
    }

    /**
     * Resolve the public URL for the avatar image.
     */
    public function avatarUrl(): string
    {
        if (empty($this->avatar_path)) {
            return asset('images/tamara_portrait.jpg');
        }

        if (str_starts_with($this->avatar_path, 'http://') || str_starts_with($this->avatar_path, 'https://')) {
            return $this->avatar_path;
        }

        if (str_starts_with($this->avatar_path, 'images/')) {
            return asset($this->avatar_path);
        }

        return Storage::disk('public')->url($this->avatar_path);
    }
}
