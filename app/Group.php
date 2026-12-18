<?php

namespace App;

use App\Traits\HasStatus;
use App\Traits\HasControlledTags;
use App\Traits\HasCover;
use App\Traits\HasLocation;
use App\Casts\PlainText;
use App\Casts\LocationFromJson;
use Cviebrock\EloquentSluggable\Sluggable;
use Cviebrock\EloquentTaggable\Taggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Nicolaslopezj\Searchable\SearchableTrait;
use Venturecraft\Revisionable\RevisionableTrait;
use Watson\Validating\ValidatingTrait;
use Carbon\Carbon;
use App\File;
use App\CalendarEvent;
use App\Invite;


/**
 * @property int $id
 * @property mixed $name
 * @property string $body
 * @property string|null $cover
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string $color
 * @property int $group_type
 * @property mixed $location
 * @property float $latitude
 * @property float $longitude
 * @property array<array-key, mixed> $settings
 * @property string $slug
 * @property int $status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\User> $admins
 * @property-read int|null $admins_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, CalendarEvent> $calendarevents
 * @property-read int|null $calendarevents_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Membership> $candidates
 * @property-read int|null $candidates_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Discussion> $discussions
 * @property-read int|null $discussions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, File> $files
 * @property-read int|null $files_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, File> $folders
 * @property-read int|null $folders_count
 * @property-read array $tag_array
 * @property-read array $tag_array_normalized
 * @property-read string $tag_list
 * @property-read string $tag_list_normalized
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Invite> $invites
 * @property-read int|null $invites_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\User> $membership
 * @property-read int|null $membership_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Membership> $memberships
 * @property-read int|null $memberships_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Venturecraft\Revisionable\Revision> $revisionHistory
 * @property-read int|null $revision_history_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Tag> $tags
 * @property-read int|null $tags_count
 * @property-read \App\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group closed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group findSimilarSlugs(string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group isNotTagged()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group isTagged()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group notSecret()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group open()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group public()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group search($search, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group searchRestricted($search, $restriction, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group secret()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereCover($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereGroupType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group withAllTags($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group withAnyTags($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group withUniqueSlugConstraints(\Illuminate\Database\Eloquent\Model $model, string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group withoutAllTags($tags, bool $includeUntagged = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group withoutAnyTags($tags, bool $includeUntagged = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Group withoutTrashed()
 * @mixin \Eloquent
 */
class Group extends Model
{
    use ValidatingTrait;
    use RevisionableTrait;
    use SoftDeletes;
    use Taggable;
    use Sluggable;
    use SearchableTrait;
    use HasStatus;
    use hasCover;
    use hasLocation;
    use HasControlledTags;

    protected $rules = [
        'name' => 'required',
        'body' => 'required',
    ];

    protected $fillable = ['id', 'name', 'body', 'cover', 'slug'];


    protected function casts(): array
    {
        return [
            'name' => PlainText::class,
            'location' => LocationFromJson::class,
            'user_id' => 'integer',
            'settings' => 'array'
        ];
    }


    protected $keepRevisionOf = ['name', 'body', 'cover', 'color', 'group_type', 'location', 'settings', 'slug', 'status'];

    /**** various group types ****/
    // open group, default
    public const OPEN = 0;
    public const CLOSED = 1;
    public const SECRET = 2;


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
            'groups.name'    => 10,
            'groups.body'    => 10,
            'groups.location' => 2,
        ],
    ];

    public $type = 'group';

    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
                'reserved' => ['reply', 'reply-', 'admin-'],
                'unique' => true,
            ],
        ];
    }

    public function getType()
    {
        return 'group';
    }


    /**
     * Returns the css color (yes) of this group. Curently random generated.
     */
    public function color()
    {
        if ($this->color) {
            return $this->color;
        } else {
            $this->color = 'rgb(' . rand(0, 200) . ' , ' . rand(0, 200) . ' , ' . rand(0, 200) . ')';
            $this->save();

            return $this->color;
        }
    }

    /**
     * Returns all the users of this group.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User, $this>
     */
    public function users(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(\App\User::class, 'membership')
            ->where('membership', '>=', \App\Membership::MEMBER)
            ->withTimestamps()
            ->withPivot('membership');
    }

    /**
     * Returns all the admins of this group.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User, $this>
     */
    public function admins(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(\App\User::class, 'membership')
            ->where('membership', \App\Membership::ADMIN)
            ->withTimestamps()
            ->withPivot('membership');
    }

    /**
     * Returns all the candidates of this group.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Membership, $this>
     */
    public function candidates(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Membership::class)
            ->where('membership', \App\Membership::CANDIDATE);
    }

    /**
     * The user who created or updated this group title and description.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, $this>
     */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\User::class)->withTrashed();
    }

    /**
     * return membership for the current user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User, $this>
     */
    public function membership(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        if (\Auth::check()) {
            return $this->belongsToMany(\App\User::class, 'membership')
                ->where('user_id', '=', \Auth::id())
                ->withPivot('membership');
        } else {
            return $this->belongsToMany(\App\User::class, 'membership')
                ->withPivot('membership');
        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Membership, $this>
     */
    public function memberships(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Membership::class);
    }

    /**
     * Returns all the discussions belonging to this group.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Discussion, $this>
     */
    public function discussions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Discussion::class);
    }

    /**
     * Returns all the events belonging to this group.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<CalendarEvent, $this>
     */
    public function calendarevents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CalendarEvent::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<File, $this>
     */
    public function files(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(File::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<File, $this>
     */
    public function folders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(File::class)->where('item_type', File::FOLDER);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Invite, $this>
     */
    public function invites(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Invite::class);
    }

    /**
     *   Returns true if current user is a member of this group.
     */
    public function isMember()
    {
        if (\Auth::check()) {
            $membership = $this->memberships()
                ->where('user_id', \Auth::id())
                ->first();

            return $membership !== null && $membership->membership >= \App\Membership::MEMBER;
        }

        return false;
    }

    /**
     * Returns membership info for curently logged user
     * Returns false if no membership found.
     */
    public function getMembership()
    {
        if (\Auth::check()) {
            return $this->memberships()
                ->where('user_id', \Auth::id())
                ->value('membership') ?? false;
        }

        return false;
    }

    /** constructs a links to the group **/
    public function link()
    {
        return route('groups.show', $this);
    }

    /**
     * Returns the inbox email of this group (if it has one).
     * A group has an inbox if INBOX_DRIVER is not null in .env
     */
    public function inbox()
    {
        if (config('agorakit.inbox_driver')) {
            return config('agorakit.inbox_prefix') . $this->slug . config('agorakit.inbox_suffix');
        } else {
            return false;
        }
    }


    /** returns true if the group is open (joinable by all) **/
    public function isOpen()
    {
        if ($this->group_type == $this::OPEN) {
            return true;
        } else {
            return false;
        }
    }

    /** returns true if the group is closed (invite/ask to join only) **/
    public function isClosed()
    {
        if ($this->group_type == $this::CLOSED) {
            return true;
        } else {
            return false;
        }
    }

    /** returns true if the group is secret (hidden, invite only) **/
    public function isSecret()
    {
        if ($this->group_type == $this::SECRET) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Scope a query to only include public groups.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublic($query)
    {
        return $query->where('group_type', $this::OPEN);
    }

    /**
     * Scope a query to only include open groups.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOpen($query)
    {
        return $query->where('group_type', $this::OPEN);
    }

    /**
     * Scope a query to only include closed groups.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeClosed($query)
    {
        return $query->where('group_type', $this::CLOSED);
    }

    /**
     * Scope a query to only include secret groups.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSecret($query)
    {
        return $query->where('group_type', $this::SECRET);
    }

    /**
     * Scope a query to exclude secret groups.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotSecret($query)
    {
        return $query->where('group_type', '!=', $this::SECRET);
    }

    public function scopeActive($query)
    {
        return $query->where('updated_at', '>', Carbon::now()->subMonths(3)->toDateTimeString());
    }


    /**
     * Returns the current setting $key for the group, $default if not set.
     */
    public function getSetting($key, $default = false)
    {
        $settings = $this->settings;
        if (isset($settings[$key])) {
            return $settings[$key];
        } else {
            return $default;
        }
    }

    /**
     * Set the setting $key to $value for the group
     * No validation is made on this layer, settings are stored in the json text field of the DB.
     */
    public function setSetting($key, $value)
    {
        $settings = $this->settings;
        $settings[$key] = $value;
        $this->settings = $settings;

        return $this->save();
    }

    /**
     * Get named locations in the group
     */
    public function getNamedLocations()
    {
        $arr = [];
        if ($this->location->name) {
            $arr[$this->location->name] = $this->location;
        }
        foreach ($this->calendarevents()->get() as $calendarevent) {
            if ($calendarevent->location->name) {
                $key = $calendarevent->location->name . $calendarevent->location->city;
                $arr[$key] = $calendarevent->location;
            }
        }
        ksort($arr);

        return $arr;
    }
}
