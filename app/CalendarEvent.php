<?php

namespace App;

use App\User;
use App\Group;
use App\Traits\HasControlledTags;
use App\Traits\HasVisibility;
use App\Enums\ContentVisibility;
use App\Traits\HasCover;
use App\Traits\HasLocation;
use App\Casts\LocationFromJson;
use App\Casts\PlainText;
use Cviebrock\EloquentTaggable\Taggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use \Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Nicolaslopezj\Searchable\SearchableTrait;
use Venturecraft\Revisionable\RevisionableTrait;
use Watson\Validating\ValidatingTrait;

/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $group_id
 * @property int $user_id
 * @property mixed $name
 * @property string $body
 * @property \Illuminate\Support\Carbon $start
 * @property \Illuminate\Support\Carbon $stop
 * @property mixed $location
 * @property float $latitude
 * @property float $longitude
 * @property ContentVisibility $visibility
 * @property string $cover
 * @property \Illuminate\Support\Carbon|null $registration_closes_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User> $attending
 * @property-read int|null $attending_count
 * @property-read array $tag_array
 * @property-read array $tag_array_normalized
 * @property-read string $tag_list
 * @property-read string $tag_list_normalized
 * @property-read Group|null $group
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User> $maybeAttending
 * @property-read int|null $maybe_attending_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User> $notAttending
 * @property-read int|null $not_attending_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User> $participation
 * @property-read int|null $participation_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Venturecraft\Revisionable\Revision> $revisionHistory
 * @property-read int|null $revision_history_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Tag> $tags
 * @property-read int|null $tags_count
 * @property-read User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent isNotTagged()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent isTagged()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent private()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent public()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent search($search, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent searchRestricted($search, $restriction, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereCover($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereRegistrationClosesAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereStop($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereVisibility($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent withAllTags($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent withAnyTags($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent withoutAllTags($tags, bool $includeUntagged = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent withoutAnyTags($tags, bool $includeUntagged = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent withoutTrashed()
 * @mixin \Eloquent
 */
class CalendarEvent extends Model
{
    use ValidatingTrait;
    use RevisionableTrait;
    use SoftDeletes;
    use Taggable;
    use SearchableTrait;
    use hasLocation;
    use HasControlledTags;
    use HasVisibility;
    use HasCover;


    protected $rules = [
        'name'     => 'required',
        'user_id'  => 'required|exists:users,id',
        'group_id' => 'required|exists:groups,id',
        'start'    => 'required',
        'stop'     => 'required',
    ];

    protected $fillable = ['id', 'name', 'body', 'start', 'stop', 'visibility', 'location', 'registration_closes_at'];
    protected $with = ['attending', 'notAttending']; // always load participants with events

    protected $table = 'calendar_events';
    public $timestamps = true;


    protected function casts(): array
    {
        return [
            'visibility' => ContentVisibility::class,
            'name' => PlainText::class,
            'location' => LocationFromJson::class,
            'user_id' => 'integer',
            'deleted_at' => 'datetime',
            'start' => 'datetime',
            'stop' => 'datetime',
            'registration_closes_at' => 'datetime'
        ];
    }


    protected $keepRevisionOf = ['name', 'start', 'stop', 'body', 'location'];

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
            'calendar_events.name'    => 10,
            'calendar_events.body'    => 10,
            'calendar_events.location' => 2,
        ],
    ];

    public function getType()
    {
        return 'calendarevent';
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class)->withTrashed();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed()->withDefault(
            User::getAnonymousUser()
        );
    }

    public function link()
    {
        return route('groups.calendarevents.show', [$this->group, $this]);
    }

    /**
     * The users attending (or not) this event.
     *
     * @return BelongsToMany<User, $this>
     */
    public function participation(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('status', 'notification');
    }


    /**
     * The users attending this event.
     *
     * @return BelongsToMany<User, $this>
     */
    public function attending(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->wherePivot('status', '10');
    }

    /**
     * The users NOT attending this event.
     *
     * @return BelongsToMany<User, $this>
     */
    public function notAttending(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->wherePivot('status', '-10');
    }

    /**
     * The users MAYBE attending this event.
     *
     * @return BelongsToMany<User, $this>
     */
    public function maybeAttending(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->wherePivot('status', '0');
    }

    public function hasRegistrationClosesAt(): bool
    {
        return !is_null($this->registration_closes_at);
    }

    public function isRegistrationClosed(\DateTime $now): bool
    {
        return !$this->isRegistrationOpen($now);
    }

    public function isRegistrationOpen(\DateTime $now): bool
    {
        return $this->hasRegistrationClosesAt() && $now <= $this->registration_closes_at;
    }
}
