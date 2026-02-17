<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Heading extends Model
{
    protected $fillable = ['section_id', 'title', 'slug', 'help_text', 'field_type', 'sort_order', 'is_required'];

    protected function casts(): array
    {
        return ['is_required' => 'boolean'];
    }

    public function section() { return $this->belongsTo(Section::class); }
    public function clinicContent() { return $this->hasMany(ClinicContent::class); }
}
