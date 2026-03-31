<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'proposed_by',
        'student_id',
        'title',
        'description',
        'type',
        'status',
        'academic_year',
        'rejection_reason'
    ];

    public function proposedBy()
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function supervisions()
    {
        return $this->hasMany(Supervision::class);
    }

    public function livrables()
    {
        return $this->hasMany(Livrable::class);
    }

    public function soutenance()
    {
        return $this->hasOne(Soutenance::class);
    }
}
