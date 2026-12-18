<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $provider
 * @property string $provider_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile whereProvider($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile whereProviderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialProfile whereUserId($value)
 * @mixin \Eloquent
 */
class SocialProfile extends Model
{
    protected $table = 'social_profiles';

    protected $fillable = ['user_id', 'provider', 'provider_id'];

    /**
     * The user linked to this social profile.
     */
    public function user() : \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\User::class);
    }
}
