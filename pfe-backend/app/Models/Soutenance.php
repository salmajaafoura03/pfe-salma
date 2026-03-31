<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soutenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'soutenance_date',
        'room',
        'note_final',
        'remarks'
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function juryMembers()
    {
        return $this->hasMany(JuryMember::class);
    }
}
