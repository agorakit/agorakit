<?php

namespace App;

use App\Traits\HasStatus;
use App\Traits\HasControlledTags;
use Cviebrock\EloquentTaggable\Taggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Nicolaslopezj\Searchable\SearchableTrait;
use Venturecraft\Revisionable\RevisionableTrait;
use Watson\Validating\ValidatingTrait;
use App\User;
use App\UserReadDiscussion;
use Auth;
use Carbon\Carbon;

/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string $name
 * @property string $body
 * @property int $group_id
 * @property int $user_id
 * @property int $total_comments
 * @property int $status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Comment> $comments
 * @property-read int|null $comments_count
 * @property-read array $tag_array
 * @property-read array $tag_array_normalized
 * @property-read string $tag_list
 * @property-read string $tag_list_normalized
 * @property-read \App\Group|null $group
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Reaction> $reactions
 * @property-read int|null $reactions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Venturecraft\Revisionable\Revision> $revisionHistory
 * @property-read int|null $revision_history_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Tag> $tags
 * @property-read int|null $tags_count
 * @property-read User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, UserReadDiscussion> $userReadDiscussion
 * @property-read int|null $user_read_discussion_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion isNotTagged()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion isTagged()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion search($search, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion searchRestricted($search, $restriction, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereTotalComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion withAllTags($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion withAnyTags($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion withoutAllTags($tags, bool $includeUntagged = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion withoutAnyTags($tags, bool $includeUntagged = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discussion withoutTrashed()
 * @mixin \Eloquent
 */
class Discussion extends Model
{
    use RevisionableTrait;
    use ValidatingTrait;
    use SoftDeletes;
    use Taggable;
    use SearchableTrait;
    use HasStatus;
    use HasControlledTags;

    protected $rules = [
        'name'     => 'required',
        'body'     => 'required',
        'user_id'  => 'required|exists:users,id',
        'group_id' => 'required|exists:groups,id',
    ];

    protected $fillable = ['name', 'body', 'group_id'];
    protected $keepRevisionOf = ['name', 'body', 'status'];
    protected $table = 'discussions';
    public $timestamps = true;
    public int $unreadcounter;
    public int $read_comments;

    protected $casts = [
        'user_id' => 'integer',
        'deleted_at' => 'datetime'
    ];

    public $modelName = 'discussion';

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
            'discussions.name'    => 10,
            'discussions.body'    => 10,
        ],
    ];

    public function getType()
    {
        return 'discussion';
    }

    /**
     * Unread count of comments for the current user
     */
    public function unReadCount()
    {
        if (Auth::guest()) {
            return 0;
        }

        $userReadDiscussion = $this->userReadDiscussion->first();

        if ($userReadDiscussion) {
            return $this->comments->count() - $userReadDiscussion->read_comments + 1;
        }

        return $this->comments->count() + 1;
    }

    /**
     * Mark this discussion as read for the current user
     */
    public function markAsRead()
    {
        $userReadDiscussion = UserReadDiscussion::firstOrNew(['user_id' => Auth::id(), 'discussion_id' => $this->id]);
        $userReadDiscussion->read_comments = $this->comments->count() + 1;
        $userReadDiscussion->read_at = Carbon::now();
        return $userReadDiscussion->save();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Group, $this>
     */
    public function group(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Group::class)->withTrashed();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, $this>
     */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\User::class)->withTrashed()->withDefault(
            User::getAnonymousUser()
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Comment, $this>
     */
    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Comment::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<UserReadDiscussion, $this>
     */
    public function userReadDiscussion(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // guests have no read status, the relation stays empty for them
        return $this->hasMany(\App\UserReadDiscussion::class)->where('user_id', '=', \Auth::id() ?? 0);
    }

    public function link()
    {
        return route('groups.discussions.show', [$this->group, $this]);
    }


    /**
     * Returns the inbox email of this discussion (if it has one).
     * A discussion has an inbox if INBOX_DRIVER is not null in .env
     */
    public function inbox()
    {
        if (config('agorakit.inbox_driver')) {
            return config('agorakit.inbox_prefix') . 'reply-' . $this->id . config('agorakit.inbox_suffix');
        } else {
            return false;
        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<Reaction, $this>
     */
    public function reactions(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(Reaction::class, 'reactable');
    }
}
