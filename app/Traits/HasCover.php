<?php

namespace App\Traits;

use Intervention\Image\Laravel\Facades\Image;
use Storage;
use Illuminate\Http\Request;
use Throwable;
use App\File;
use App\Group;
use App\User;
use App\CalendarEvent;


/**
 * This trait allows any model to have an image cover
 * Storage :
 * - users in users/[id]/cover|small|medium|large.jpg
 * - groups is groups/[id]/cover|small|medium|large.jpg
 * - events in groups/[id]/calendarevents/[id]/cover|small|medium|large.jpg
 * - files in groups/[id]/files/[id]/small|medium|large.jpg
 *
 * Available sizes :
 * - small
 * - medium
 * - large
 * - square
 */
trait HasCover
{
    // list of available sizes (for validation)
    private $sizes = ['small', 'medium', 'large'];

    /**
     * Return the path where the covers and thumbnails are stored for this model
     */
    public function getCoverPath()
    {
        try {
            if ($this instanceof Group) {
                $path =  'groups/' . $this->id . '/';
            } elseif ($this instanceof User) {
                $path =  'users/' . $this->id  . '/';
            } elseif ($this instanceof File) {
                if (!$this->group) {
                    return false;
                }
                $path =  'groups/' . $this->group->id . '/files/' . $this->id . '/';
            } elseif ($this instanceof CalendarEvent) {
                if (!$this->group) {
                    return false;
                }
                $path =  'groups/' . $this->group->id . '/calendarevents/' . $this->id . '/';
            } else {
                $path = false;
            }
            return $path;
        } catch (Exception $e) {
            report($e);
            return false;
        }
    }

    /**
     * Returns wether a cover.jpg file has been stored for this model, which means a thumbnail can be derived
     */
    public function hasCover()
    {
        if ($this->getCoverPath()) {
            return Storage::exists($this->getCoverPath() . 'cover.jpg');
        } else {
            return false;
        }
    }

    /**
     * Returns the cover file response
     */
    public function getCover($size = 'medium')
    {
        if ($this->hasCover()) {
            if (in_array($size, $this->sizes)) {
                if (Storage::exists($this->getCoverPath() . $size . '.jpg')) {
                    return response()->file(Storage::path($this->getCoverPath() . $size . '.jpg'));
                } else {
                    $this->generateThumbnails();
                    return response()->file(Storage::path($this->getCoverPath() . $size . '.jpg'));
                }
            }
        }
        return abort(404);
    }


    /**
     * Save the cover for this model from the request. Request should contain a "cover" field
     */
    public function setCoverFromRequest(Request $request)
    {
        if ($request->hasFile('cover')) {
            try {
                Storage::makeDirectory($this->getCoverPath());
                $image = Image::read($request->file('cover'));
                $image->save(Storage::path($this->getCoverPath() . 'cover.jpg'));
                $this->generateThumbnails();
            } catch (Throwable $e) {
                report($e);
                return false;
            }
            return true;
        }

        return false;
    }

    /**
     * Generate all thumbnails sizes for this model
     */
    public function generateThumbnails()
    {
        // if the model is a file, we take directly the uploaded file as a base to generate the thumbnail
        if ($this instanceof File && $this->isImage()) {
            $image = Image::read(Storage::path($this->path));
        } else {
            $image = Image::read(Storage::path($this->getCoverPath() . 'cover.jpg'));
        }

        // make cover path if needed
        Storage::makeDirectory($this->getCoverPath());

        $image->scaleDown(width: 1024);
        $image->save(Storage::path($this->getCoverPath() . 'large.jpg'));

        $image->cover(400, 300);
        $image->save(Storage::path($this->getCoverPath() . 'medium.jpg'));

        $image->cover(64, 64);
        $image->save(Storage::path($this->getCoverPath() . 'small.jpg'));
    }

    /**
     * Delete all cover variations for this model
     */
    public function deleteCover()
    {
        try {
            if ($this->getType() <> "file") {
                Storage::delete($this->getCoverPath() . 'cover.jpg');
            }

            Storage::delete($this->getCoverPath() . 'small.jpg');
            Storage::delete($this->getCoverPath() . 'medium.jpg');
            Storage::delete($this->getCoverPath() . 'large.jpg');
        } catch (Exception $e) {
            report($e);
            return false;
        }

        return true;
    }
}
