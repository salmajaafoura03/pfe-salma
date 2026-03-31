<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'speciality',
        'department'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function proposedSubjects()
    {
        return $this->hasMany(Subject::class, 'proposed_by');
    }

    public function assignedSubject()
    {
        return $this->hasOne(Subject::class, 'student_id');
    }

    public function supervisions()
    {
        return $this->hasMany(Supervision::class, 'supervisor_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
    public function isStudent()
    {
        return $this->role === 'student';
    }
    public function isTeacher()
    {
        return $this->role === 'teacher';
    }
    public function isCompany()
    {
        return $this->role === 'company';
    }
}
