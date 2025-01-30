<?php

namespace App\Models;

use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use LogsActivity;
    use Notifiable;
    use SoftDeletes;

    // Storage Directories
    public const PROFILE_PICTURE_STORAGE_DIRECTORY = "profile-pictures";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'user_type',
        'status',
        'profile_picture',
        'fcm_token',
        'country_id',
        'city_id',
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
     * Get Profile Picture Url
     *
     * @return string
     */
    public function getProfilePictureUrlAttribute(): string
    {
        if (Storage::disk('public')->exists($this->profile_picture)) {
            return asset(Storage::disk('public')->url($this->profile_picture));
        }
        return asset('assets/admin/img/avatars/no-avatar.png');
    }

    /**
     * A user has one freelancer request.
     *
     * @return HasOne
     */
    public function freelancerRegistrationRequest(): HasOne
    {
        return $this->hasOne(FreelancerRequest::class);
    }

    /**
     * Log Activity
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    /**
     * Relation with User Location
     *
     * @return HasOne
     */
    public function location(): HasOne
    {
        return $this->hasOne(UserLocation::class);
    }

    /**
     * Relation with Freelancer Detail
     *
     * @return HasOne
     */
    public function freelancerDetail(): HasOne
    {
        return $this->hasOne(FreelancerDetail::class);
    }

    /**
     * Relation with Country
     *
     * @return BelongsTo
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Relation with City
     *
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Relation with portfolio
     *
     * @return HasMany
     */
    public function portfolio(): HasMany
    {
        return $this->hasMany(FreelancerPortfolio::class, 'freelancer_id');
    }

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
            'status' => UserStatus::class,
            'user_type' => UserTypeEnum::class,
        ];
    }
}
