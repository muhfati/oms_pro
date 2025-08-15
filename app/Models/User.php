<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\StaffAttachments; 

class User extends Authenticatable
{
    use LogsActivity, HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $dates=["deleted_at"];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'address',
        'gender',
        'phone_no',
        'date_of_birth',
        'email',
        'password',
        'signature',
        'login_status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logOnly(['*']);
        // Chain fluent methods for configuration options
    }


        public function profileImageAttachment()
    {
        // Define the one-to-one relationship.
        // 'user_id' is the foreign key on the 'staff_attachments' table
        // 'id' is the primary key on the 'users' table (default, can be omitted)
        return $this->hasOne(StaffAttachments::class, 'user_id', 'id')
                    ->where('upload_type_id', 2); // Crucial: Filter for profile pictures
    }

        public function getProfileImageUrlAttribute()
    {
        // Use optional() to safely check if the relationship exists and if upload_file has a value.
        $filename = optional($this->profileImageAttachment)->upload_file;

        if ($filename) {
            // This path must match your public storage location for user profile images.
            // Based on your previous working code, it's 'uploads/userProfiles/'.
            return asset('uploads/userProfiles/' . $filename);
        }

        // Default image path if no profile picture is uploaded or found.
        return asset('assets/img/user.png');
    }
}
