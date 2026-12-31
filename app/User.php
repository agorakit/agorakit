<?php

namespace App;

use App\Traits\HasControlledTags;
use App\Traits\HasCover;
use App\Traits\HasLocation;
use App\Casts\PlainText;
use Cviebrock\EloquentSluggable\Sluggable;
use Cviebrock\EloquentTaggable\Taggable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Nicolaslopezj\Searchable\SearchableTrait;
use Venturecraft\Revisionable\RevisionableTrait;
use Watson\Validating\ValidatingTrait;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Membership;
use App\Enums\MembershipLevel;

/**
 * @property int $id
 * @property mixed $name
 * @property string $email
 * @property string $password
 * @property int $verified
 * @property string|null $token
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $body
 * @property array<array-key, mixed>|null $preferences
 * @property int $admin
 * @property mixed|null $location
 * @property float|null $latitude
 * @property float|null $longitude
 * @property mixed $username
 * @property bool $is_banned
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\CalendarEvent> $calendarevents
 * @property-read int|null $calendarevents_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Comment> $comments
 * @property-read int|null $comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Discussion> $discussions
 * @property-read int|null $discussions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Discussion> $discussionsSubscribed
 * @property-read int|null $discussions_subscribed_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\File> $files
 * @property-read int|null $files_count
 * @property-read array $tag_array
 * @property-read array $tag_array_normalized
 * @property-read string $tag_list
 * @property-read string $tag_list_normalized
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Group> $groups
 * @property-read int|null $groups_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Membership> $invites
 * @property-read int|null $invites_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Membership> $memberships
 * @property-read int|null $memberships_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Venturecraft\Revisionable\Revision> $revisionHistory
 * @property-read int|null $revision_history_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Tag> $tags
 * @property-read int|null $tags_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User admins()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User findSimilarSlugs(string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User isNotTagged()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User isTagged()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User search($search, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User searchRestricted($search, $restriction, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User verified()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsBanned($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePreferences($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withAllTags($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withAnyTags($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withUniqueSlugConstraints(\Illuminate\Database\Eloquent\Model $model, string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutAllTags($tags, bool $includeUntagged = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutAnyTags($tags, bool $includeUntagged = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTrashed()
 * @mixin \Eloquent
 */
class User extends Authenticatable
{
    use Notifiable;
    use ValidatingTrait;
    use RevisionableTrait;
    use SoftDeletes;
    use Sluggable;
    use Taggable;
    use SearchableTrait;
    use hasLocation;
    use HasControlledTags;
    use HasCover;


    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'provider',
        'provider_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'token',
    ];

    protected $casts = [
        'name' => PlainText::class,
        'username' => PlainText::class,
        'preferences' => 'array',
        'is_banned' => 'boolean'
    ];

    protected $rules = [
        'email'    => 'required|email|unique:users',
        'username'    => 'unique:users|alpha_dash',
    ];

    protected $keepRevisionOf = ['name', 'body', 'email', 'admin', 'location', 'is_banned'];

    protected $with = ['memberships'];

    /**
     * Searchable rules.
     *
     * @var array
     */
    protected $searchable = [
        /*
        * Columns and their priority in search results.
        * Columns with higher values are more important.
        * Columns with equal values have equal importance.
        *
        * @var array
        */
        'columns' => [
            'users.name'    => 10,
            'users.body'    => 10,
        ],
    ];


    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'username';
    }

    public function getType()
    {
        return 'user';
    }

    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'username' => [
                'unique' => true,
                'source'   => 'name',
                'reserved' => ['my'],
            ],
        ];
    }

    /**
     * Returns the preferred locale of the user. It is set in the preferences row in the DB.
     */
    public function preferredLocale()
    {
        return $this->getPreference('locale', config('app.locale'));
    }

    // Name of user should be set by user, but if we don't have it, we can just extract it from email
    public function getNameAttribute($value)
    {
        if ($value) {
            return strip_tags($value);
        }
        $name = explode("@", $this->email);
        return strip_tags($name[0]);
    }


    /**
     * Force sluggification of username
     */
    public function setUsernameAttribute($value)
    {
        $this->attributes['username'] = Str::slug($value);
    }

    /**
     * Boot the model.
     *
     * @return void
     */
    public static function boot()
    {
        parent::boot();
        static::creating(function ($user) {
            $user->token = str_random(30);

            // first created user is automatically an admin
            if (\App\User::count() == 0) {
                $user->admin = 1;
            }
        });
    }

    /**
     * Re-generates token if none is set
     */
    public function getToken()
    {
        if ($this->token) {
            return $this->token;
        } else {
            $this->token = str_random(30);
            $this->save();
            return $this->token;
        }
    }


    /**
     * Confirm the user and invalidate token
     *
     * @return void
     */
    public function confirmEmail()
    {
        $this->verified = true;
        $this->token = null;
        $this->save();
    }

    /**
     * Returns true if the user is member of $group.
     */
    public function isMemberOf(Group $group)
    {
        foreach ($this->memberships as $membership) {
            if (($membership->group_id == $group->id) && ($membership->membership >= MembershipLevel::MEMBER)) {
                return true;
            }
        }
        return false;
    }


    /**
     * Returns true if the user is admin of $group
     */
    public function isAdminOf(Group $group)
    {
        foreach ($this->memberships as $membership) {
            //dd ($membership);
            if (($membership->group_id == $group->id) && ($membership->membership === MembershipLevel::ADMIN)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Returns true if the user is candidate of $group
     */
    public function isCandidateOf(Group $group)
    {
        foreach ($this->memberships as $membership) {
            if (($membership->group_id == $group->id) && ($membership->membership === MembershipLevel::CANDIDATE)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Returns true if the user is super admin.
     */
    public function isAdmin()
    {
        if ($this->admin == 1) {
            return true;
        }

        return false;
    }

    /**
     * Returns true if the user is banned.
     */
    public function isBanned()
    {
        if ($this->is_banned == 1) {
            return true;
        }

        return false;
    }

    /**
     * Returns true if the user's email is verified.
     */
    public function isVerified()
    {
        if ($this->verified == 1) {
            return true;
        }

        return false;
    }

    public function scopeAdmins($query)
    {
        return $query->where('admin', 1);
    }

    public function scopeVerified($query)
    {
        return $query->where('verified', 1);
    }

    public function scopeActive($query)
    {
        return $query->where('users.updated_at', '>', Carbon::now()->subMonths(3)->toDateTimeString());
    }

    /**
     * The groups this user is part of.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Group, $this>
     */
    public function groups(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(\App\Group::class, 'membership')
            ->where('membership.membership', '>=', MembershipLevel::MEMBER)
            ->orderBy('status', 'desc')
            ->orderBy('name')
            ->withTimestamps();
    }

    /**
     * The events this user attends to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<CalendarEvent, $this>
     */
    public function calendarevents(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(\App\CalendarEvent::class);
    }



    public function isAttending(CalendarEvent $calendarevent)
    {
        $participation = Participation::firstOrNew(['user_id' => $this->id, 'calendar_event_id' => $calendarevent->id]);
        if ($participation->status == Participation::PARTICIPATE && $participation->exists) {
            return true;
        } else {
            return false;
        }
    }


    public function isNotAttending(CalendarEvent $calendarevent)
    {
        $participation = Participation::firstOrNew(['user_id' => $this->id, 'calendar_event_id' => $calendarevent->id]);
        if ($participation->status == Participation::WONT_PARTICIPATE) {
            return true;
        } else {
            return false;
        }
    }

    public function isMaybeAttending(CalendarEvent $calendarevent)
    {
        $participation = Participation::firstOrNew(['user_id' => $this->id, 'calendar_event_id' => $calendarevent->id]);
        if ($participation->status == Participation::UNDECIDED) {
            return true;
        } else {
            return false;
        }
    }


    public function participation(CalendarEvent $calendarevent)
    {
        return Participation::firstOrNew(['user_id' => $this->id, 'calendar_event_id' => $calendarevent->id]);
    }

    /**
     * Returns all memberships
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Membership, $this>
     */
    public function memberships(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Membership::class);
    }

    /**
     * Returns only invites membership
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Membership, $this>
     */
    public function invites(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Membership::class)->where('membership.membership', MembershipLevel::INVITED);
    }



    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough<Discussion, Group, $this>
     */
    public function discussionsSubscribed(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(\App\Discussion::class, \App\Group::class);
    }

    /**
     * Discussions by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Discussion, $this>
     */
    public function discussions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Discussion::class);
    }

    /**
     * Discussions by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Comment, $this>
     */
    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Comment::class);
    }

    /**
     * Discussions by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<File, $this>
     */
    public function files(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\File::class);
    }


    public function link()
    {
        return route('users.show', [$this]);
    }

    // create and return an anonymous user, cached
    public static function getAnonymousUser()
    {

        static $anonymous = null;
        if ($anonymous !== null) {
            return $anonymous;
        }

        $anonymous = \App\User::firstOrNew(['email' => 'anonymous@agorakit.localhost']);
        if ($anonymous->exists) {
            return $anonymous;
        }

        $anonymous->name = 'Anonymous';
        $anonymous->body = 'Anonymous is a system user';
        $anonymous->verified = 1;
        $anonymous->save();

        return $anonymous;
    }

    /**
     * Returns the current preference $key for the user, $default if not set.
     */
    public function getPreference($key, $default = false)
    {
        $preferences = $this->preferences;
        if (isset($preferences[$key])) {
            return $preferences[$key];
        } else {
            return $default;
        }
    }

    /**
     * Set the preference $key to $value for the user
     * No validation is made on this layer, preferences are stored in the json text field of the DB.
     */
    public function setPreference($key, $value)
    {
        $preferences = $this->preferences;
        $preferences[$key] = $value;
        $this->preferences = $preferences;

        return $this->save();
    }
}
