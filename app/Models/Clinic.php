<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    protected $fillable = [
        'name', 'slug', 'org_number', 'email', 'phone', 'address', 'city', 'logo', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function users() { return $this->hasMany(User::class); }
    public function content() { return $this->hasMany(ClinicContent::class); }

    public function completionPercent(): int
    {
        $totalHeadings = \App\Models\Heading::count();
        if ($totalHeadings === 0) return 0;
        $filled = $this->content()->whereNotNull('content')->where('content', '!=', '')->count();
        return (int) round(($filled / $totalHeadings) * 100);
    }
}
