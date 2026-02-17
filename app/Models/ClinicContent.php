<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicContent extends Model
{
    protected $table = 'clinic_content';

    protected $fillable = ['clinic_id', 'heading_id', 'content', 'last_edited_by'];

    public function clinic() { return $this->belongsTo(Clinic::class); }
    public function heading() { return $this->belongsTo(Heading::class); }
    public function editor() { return $this->belongsTo(User::class, 'last_edited_by'); }
}
