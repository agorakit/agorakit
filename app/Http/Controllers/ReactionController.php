<?php

namespace App\Http\Controllers;

use App\Comment;
use App\Discussion;
use App\Reaction;
use Auth;
use Illuminate\Http\Request;

/**
 * This controller allows users to react to discussions and comments with an emoji
 */
class ReactionController extends Controller
{
    /**
     * Adds a reaction to the $model for the current user
     * The emoji comes from the url, or from the form for any other emoji
     */
    public function react(Request $request, $model, $id, $reaction = null)
    {
        $reaction = trim($reaction ?? $request->string('reaction'));

        if (!Reaction::isEmoji($reaction)) {
            return redirect()->back()->withErrors(trans('Please pick a single emoji'));
        }

        if ($model == 'comment') {
            $model = Comment::findOrFail($id);
            $this->authorize('react', $model);
            Reaction::reactTo($model, $reaction);
        }

        if ($model == 'discussion') {
            $model = Discussion::findOrFail($id);
            $this->authorize('react', $model);
            Reaction::reactTo($model, $reaction);
        }

        return redirect()->back();
    }


    /**
     * Remove reaction for the model/id for the current user
     */
    public function unReact(Request $request, $model, $id)
    {
        if ($model == 'comment') {
            $model = Comment::findOrFail($id);
            $this->authorize('react', $model);
            Reaction::unReactTo($model);
        }

        if ($model == 'discussion') {
            $model = Discussion::findOrFail($id);
            $this->authorize('react', $model);
            Reaction::unReactTo($model);
        }

        return redirect()->back();
    }
}
