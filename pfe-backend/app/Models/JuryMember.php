<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JuryMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'soutenance_id',
        'user_id',
        'role',
        'note'
    ];

    public function soutenance()
    {
        return $this->belongsTo(Soutenance::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
