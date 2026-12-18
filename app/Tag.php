<?php

namespace App;

use Watson\Validating\ValidatingTrait;

/**
 * @property int $tag_id
 * @property string $name
 * @property string $normalized
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $color
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag byName(string $value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag whereNormalized($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag whereTagId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tag whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Tag extends \Cviebrock\EloquentTaggable\Models\Tag
{
    use ValidatingTrait;

    protected $rules = [
        'name'          => 'required',
        'normalized'    => 'unique:taggable_tags',
    ];

    /**
    * Generates a random color if none is set, and saves the tag.
    */
    public function getColorAttribute(string $value)
    {
        if ($value) {
            return $value;
        } else {
            $color = sprintf("#%06x", rand(0, 16777215));
            $this->color = $color;
            $this->save();
            return $color;
        }
    }
}
