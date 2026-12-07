<?php

namespace App;

use App\User;
use App\Group;
use App\Traits\HasControlledTags;
use App\Traits\HasVisibility;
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

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function link()
    {
        return route('groups.calendarevents.show', [$this->group, $this]);
    }

    /**
     * The users attending (or not) this event.
     */
    public function participation(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('status', 'notification');
    }


    /**
     * The users attending this event.
     */
    public function attending(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->wherePivot('status', '10');
    }

    /**
     * The users NOT attending this event.
     */
    public function notAttending(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->wherePivot('status', '-10');
    }

    /**
     * The users MAYBE attending this event.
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
