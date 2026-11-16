<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role', 'status', 'position_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function swimClasses()
    {
        return $this->belongsToMany(SwimClass::class, 'coach_swim_class', 'user_id', 'swim_class_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function coachLeaves()
    {
        return $this->hasMany(CoachLeave::class, 'user_id');
    }
}
