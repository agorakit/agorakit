<?php

namespace App;

use Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Watson\Validating\ValidatingTrait;

/**
 * @property int $id
 * @property int $user_id
 * @property string $reactable_type
 * @property int $reactable_id
 * @property string|null $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Model|\Eloquent $model
 * @property-read Model|\Eloquent $reactable
 * @property-read \App\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction whereReactableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction whereReactableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reaction whereUserId($value)
 * @mixin \Eloquent
 */
class Reaction extends Model
{
    use ValidatingTrait;

    protected $fillable = ['reactable_type', 'reactable_id', 'user_id', 'type'];

    protected $rules = [
        'reactable_id'     => 'required',
        'reactable_type'     => 'required',
        'user_id'  => 'required|exists:users,id',
        'type' => 'required',
    ];

    /**
     * Reactions used to be stored under these names.
     * They can still be found in old exports and in customized settings.
     */
    public const LEGACY_NAMES = [
        'plusone' => '👍',
        'minusone' => '👎',
        'laugh' => '😄',
        'confused' => '😕',
        'heart' => '❤️',
        'hooray' => '🎉',
        'rocket' => '🚀',
        'eyes' => '👀',
    ];

    /**
     * The emoji proposed first in the UI
     */
    public static function suggestions(): array
    {
        return array_map(
            fn ($emoji) => self::LEGACY_NAMES[$emoji] ?? $emoji,
            setting()->getArray('reactions')
        );
    }

    /**
     * The reactions of a model grouped by emoji, ready to show in the UI
     *
     * @return Collection<string, array{count: int, names: string, mine: bool, url: string}>
     */
    public static function summary(Discussion|Comment $model): Collection
    {
        return $model->reactions->loadMissing('user')->filter->user->groupBy('type')
            ->map(function ($reactions, $emoji) use ($model) {
                $mine = Auth::check() && $reactions->contains('user_id', Auth::id());
                $target = ['model' => $model->modelName, 'id' => $model->id];

                return [
                    'count' => $reactions->count(),
                    'names' => $reactions->pluck('user.name')->join(', '),
                    'mine' => $mine,
                    // clicking your own reaction removes it, clicking another one joins it
                    'url' => $mine
                        ? route('reaction.unreact', $target)
                        : route('reaction.react', $target + ['reaction' => $emoji]),
                ];
            });
    }

    /**
     * Whether the text is exactly one emoji: a flag, a keycap, or a pictogram with
     * its optional skin tone, tags and joined pictograms (👩🏽‍💻 is one emoji)
     */
    public static function isEmoji(?string $text): bool
    {
        return mb_strlen((string) $text) <= 20 && preg_match(
            '/^(?:\p{Regional_Indicator}{2}'
            . '|[0-9#*]\x{FE0F}?\x{20E3}'
            . '|\p{Extended_Pictographic}[\x{FE0F}\x{1F3FB}-\x{1F3FF}]?(?:[\x{E0020}-\x{E007E}]+\x{E007F})?'
            . '(?:\x{200D}\p{Extended_Pictographic}[\x{FE0F}\x{1F3FB}-\x{1F3FF}]?)*)$/Du',
            (string) $text
        ) === 1;
    }

    /**
     * Turns the old names into emoji, for example when an old export is imported
     */
    public function setTypeAttribute(?string $type): void
    {
        $this->attributes['type'] = self::LEGACY_NAMES[$type] ?? $type;
    }

    /**
     * Adds a reaction to any model
     * $reaction_type must be a single emoji
     */
    public static function reactTo($model, $reaction_type)
    {
        $reaction = Reaction::firstOrNew([
            'reactable_type' => get_class($model),
            'reactable_id'   => $model->id,
            'user_id'     => Auth::id(),
        ]);

        $reaction->type = $reaction_type;

        return $reaction->save();
    }

    /**
     * Remove reaction from model
     */
    public static function unReactTo($model)
    {
        return Reaction::where('reactable_type', get_class($model))
            ->where('reactable_id', $model->id)
            ->where('user_id', Auth::id())->delete();
    }


    /**
     * Returns the model this reaction is related to
     */
    public function reactable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo()->withTrashed();
    }

    /**
     * Returns the model this reaction is related to
     * Alias of the reactable() function
     */
    public function model(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'reactable_type', 'reactable_id')->withTrashed();
    }


    /**
     * Returns the user who reacted
     */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\User::class)->withTrashed();
    }
}
