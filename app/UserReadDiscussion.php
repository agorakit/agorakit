<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Stores the number of comments a user has read on a discussion
 *
 * @property int $id
 * @property int $user_id
 * @property int $discussion_id
 * @property int $read_comments
 * @property \Illuminate\Support\Carbon $read_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReadDiscussion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReadDiscussion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReadDiscussion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReadDiscussion whereDiscussionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReadDiscussion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReadDiscussion whereReadAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReadDiscussion whereReadComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserReadDiscussion whereUserId($value)
 * @mixin \Eloquent
 */
class UserReadDiscussion extends Model
{
    protected $table = 'user_read_discussion';

    protected $rules = [
        'user_id'       => 'required|exists:users,id',
        'discussion_id' => 'required|exists:discussions,id',
    ];

    protected $fillable = ['user_id', 'discussion_id'];

    public $timestamps = false;

    protected $casts = [
        'read_at' => 'datetime'
    ];
}
