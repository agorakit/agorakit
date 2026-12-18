<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Watson\Validating\ValidatingTrait;

/**
 * Wether a user participates or not to a specific event
 *
 * @property int $id
 * @property int $user_id
 * @property int $calendar_event_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $notification
 * @property int $status
 * @property-read \App\CalendarEvent|null $calendarevent
 * @property-read \App\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation whereCalendarEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation whereNotification($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participation withoutTrashed()
 * @mixin \Eloquent
 */
class Participation extends Model
{
    use ValidatingTrait;
    use SoftDeletes;

    public const UNDECIDED = 0;
    public const PARTICIPATE = 10;
    public const WONT_PARTICIPATE = -10;

    protected $attributes = [
        'status' => self::PARTICIPATE,
        'notification' => 60,
    ];

    protected $rules = [
        'user_id'   => 'required|exists:users,id',
        'calendar_event_id' => 'required|exists:calendar_events,id',
    ];

    protected $fillable = [
        'user_id', 'calendar_event_id', 'notification', 'status'
    ];

    protected $table = 'calendar_event_user';
    public $timestamps = true;

    public function calendarevent(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\CalendarEvent::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\User::class)->withTrashed();
    }
}
