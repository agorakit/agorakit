<?php

namespace App\Http\Controllers;

use App\File;
use App\Group;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Exception;
use Validator;

class GroupFileController extends Controller
{
    public function __construct()
    {
        $this->middleware('verified', ['only' => ['create', 'store', 'edit', 'update', 'destroy']]);
        $this->middleware('cache', ['only' => ['download', 'thumbnail', 'preview']]);
    }

    /**
     * Display a single file or the content of a folder or the root folder. 
     *
     * @return Response
     */
    public function show(Request $request, Group $group, ?File $file = null)
    {
        $this->authorize('view-files', $group);

        if ($file) {
            $this->authorize('view', $file);

            if ($file->isFolder()) {
                // first case, we have a file and it's a folder : 
                return $this->showFolder($request, $group, $file);
            } else {
                // second case, we have a file and it's... a file : 
                return $this->showFile($request, $group, $file);
            }
        } else {
            // third case, we have no file, show root of group : 
            return $this->showRootFolder($request, $group);
        }
    }

    private function showFile(Request $request, Group $group, File $file)
    {
        if ($file->parents()) {
            // load the current parent and it's parents in a single "parents" collection
            $parents = $file->parents();
            $breadcrumb = $parents->reverse();
        } else {
            $parents = false;
            $breadcrumb = false;
        }


        return view('files.show')
            ->with('title', $group->name . ' - ' . $file->name)
            ->with('file', $file)
            ->with('breadcrumb', $breadcrumb)
            ->with('group', $group)
            ->with('tab', 'files');
    }

    private function showFolder(Request $request, Group $group, File $file)
    {
        // Validate query string, I feel it's better for sql injection prevention  :-)
        if (!in_array($request->input('dir'), ['asc', 'desc', null])) {
            abort(404, 'invalid sort order');
        }

        if (!in_array($request->input('sort'), ['created_at', 'name', 'filesize', null])) {
            abort(404, 'invalid sort type');
        }


        // for the tag filter frop down
        $tags = $file->getTagsInUse();
        $tag = $request->input('tag');

        // load the current parent and it's parents in a single "parents" collection
        $parent = $file;
        $parents = $file->parents(true);
        $breadcrumb = $parents->reverse();
        $parent_id = $parent->id;


        $folders = $group->files()
            ->with('user', 'group', 'tags')
            ->where('item_type', File::FOLDER)
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->when($parent, function ($query) use ($parent) {
                return $query->where('parent_id', $parent->id);
            })
            ->when(!$parent, function ($query) {
                return $query->whereNull('parent_id');
            })
            ->get();

        $files = $group->files()
            ->with('user', 'group', 'tags')
            ->where('item_type', '<>', File::FOLDER)
            ->orderBy('status', 'desc')
            ->orderBy($request->input('sort', 'created_at'), $request->input('dir', 'desc'))
            ->when($tag, function ($query) use ($tag) {
                return $query->withAnyTags($tag);
            })
            ->when($parent, function ($query) use ($parent) {
                return $query->where('parent_id', $parent->id);
            })
            ->when(!$parent, function ($query) {
                return $query->whereNull('parent_id');
            })
            ->paginate(20);


        return view('files.index')
            ->with('title', $group->name . ' - ' . trans('Files'))
            ->with('folders', $folders)
            ->with('files', $files)
            ->with('file', $file)
            ->with('parent_id', $parent_id)
            ->with('parent', $parent)
            ->with('parents', $parents)
            ->with('breadcrumb', $breadcrumb)
            ->with('group', $group)
            ->with('tags', $tags)
            ->with('tab', 'files');
    }

    private function showRootFolder(Request $request, Group $group)
    {
        // Validate query string, I feel it's better for sql injection prevention  :-)
        if (!in_array($request->input('dir'), ['asc', 'desc', null])) {
            abort(404, 'invalid sort order');
        }

        if (!in_array($request->input('sort'), ['created_at', 'name', 'filesize', null])) {
            abort(404, 'invalid sort type');
        }

        $file = new File();
        $file->group()->associate($group);

        // for the tag filter frop down
        $tags = $file->getTagsInUse();
        $tag = $request->input('tag');


        $parent = false;
        $parents = false;
        $breadcrumb = false;
        $parent_id = false;

        $folders = $group->files()
            ->with('user', 'group', 'tags')
            ->where('item_type', File::FOLDER)
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->when($parent, function ($query) use ($parent) {
                return $query->where('parent_id', $parent->id);
            })
            ->when(!$parent, function ($query) {
                return $query->whereNull('parent_id');
            })
            ->get();

        $files = $group->files()
            ->with('user', 'group', 'tags')
            ->where('item_type', '<>', File::FOLDER)
            ->orderBy('status', 'desc')
            ->orderBy($request->input('sort', 'created_at'), $request->input('dir', 'desc'))
            ->when($tag, function ($query) use ($tag) {
                return $query->withAnyTags($tag);
            })
            ->when($parent, function ($query) use ($parent) {
                return $query->where('parent_id', $parent->id);
            })
            ->when(!$parent, function ($query) {
                return $query->whereNull('parent_id');
            })
            ->paginate(20);


        return view('files.index')
            ->with('title', $group->name . ' - ' . trans('Files'))
            ->with('folders', $folders)
            ->with('files', $files)
            ->with('parent_id', $parent_id)
            ->with('file', false)
            ->with('parent', $parent)
            ->with('parents', $parents)
            ->with('breadcrumb', $breadcrumb)
            ->with('group', $group)
            ->with('tags', $tags)
            ->with('tab', 'files');
    }


    /**
     * Get the parent file specified in the request, if present.
     *
     * @param Request $request
     * @return File|null
     */
    private function getParent(Request $request)
    {
        $parent_id = $request->input('parent_id');
        if ($parent_id) {
            $parent = File::find($request->input('parent_id'));
            $this->authorize('view', $parent);
        } else {
            $parent = null;
        }

        return $parent;
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request, Group $group)
    {
        $this->authorize('create-file', $group);

        $parent = $this->getParent($request);

        $file = new File();
        $file->group()->associate($group);

        return view('files.create')
            ->with('allowedTags', $file->getTagsInUse())
            ->with('newTagsAllowed', $file->areNewTagsAllowed())
            ->with('group', $group)
            ->with('parent', $parent)
            ->with('tab', 'files');
    }

    public function createLink(Request $request, Group $group)
    {
        $this->authorize('create-link', $group);

        $tmp_file = new File();
        $tmp_file->group()->associate($group);

        $parent = $this->getParent($request);

        return view('files.createlink')
            ->with('allowedTags', $tmp_file->getTagsInUse())
            ->with('newTagsAllowed', $tmp_file->areNewTagsAllowed())
            ->with('group', $group)
            ->with('parent', $parent)
            ->with('tab', 'files');
    }

    public function createFolder(Request $request, Group $group)
    {
        $this->authorize('create-folder', $group);

        $parent = $this->getParent($request);

        return view('files.createfolder')
            ->with('group', $group)
            ->with('parent', $parent)
            ->with('tab', 'files');
    }

    /**
     * Store a new file.
     *
     * @return Response
     */
    public function store(Request $request, Group $group)
    {
        $this->authorize('create-file', $group);


        // handle the case of a summernote upaload (via ajax)
        if ($request->ajax()) {
            // validate file size
            $validated = $request->validate([
                'file' => 'required|max:' . config('agorakit.max_file_size'),
            ]);

            if ($request->file('file')) {
                $file = new File();
                $file->forceSave();
                $file->group()->associate($group);
                $file->user()->associate(Auth::user());
                $parent = $this->getParent($request);
                if ($parent) {
                    $file->setParent($parent);
                }
                $file->addToStorage($request->file('file'));
                $group->touch();
                \Auth::user()->touch();

                return response()->json($file->id);
            }
            return response()->json('no file found in request', 404, [], JSON_UNESCAPED_SLASHES);
        }

        try {
            if ($request->file('file')) {
                // validate file size
                $validated = $request->validate([
                    'file.*' => 'required|max:' . config('agorakit.max_file_size'),
                ]);


                $file = new File();

                // we save it first to get an ID from the database, it will later be used to generate a unique filename.
                $file->forceSave(); // we bypass autovalidation, since we don't have a complete model yet, but we *need* an id

                // add group, user and tags
                $file->group()->associate($group);
                $file->user()->associate(Auth::user());

                if ($request->input('tags')) {
                    $file->tag($request->input('tags'));
                }

                $parent = $this->getParent($request);
                if ($parent) {
                    $file->setParent($parent);
                }

                // Add file to disk
                $file->addToStorage($request->file('file'));

                // update activity timestamp on parent items
                $group->touch();
                \Auth::user()->touch();

                flash(trans('Resource created successfully'));

                return redirect()->route('groups.files.show', ['group' => $group, 'file' => $parent]);
            } else {
                abort(400, trans('No file selected'));
            }
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json($e->getMessage(), 400);
            } else {
                abort(400, $e->getMessage());
            }
        }
    }



    /**
     * Store the folder in the file DB.
     *
     * @return Response
     */
    public function storeLink(Request $request, Group $group)
    {
        $this->authorize('create-file', $group);



        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'link'  => 'required|url',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = new File();
        $file->name = $request->input('title');
        $file->path = $request->input('link');
        $file->item_type = File::LINK;
        // add group
        $file->group()->associate($group);

        // add user
        $file->user()->associate(Auth::user());


        // set parent
        $parent = $this->getParent($request);
        if ($parent) {
            $file->setParent($parent);
        }

        if ($file->save()) {
            // handle tags
            if ($request->input('tags')) {
                $file->tag($request->input('tags'));
            }

            // update activity timestamp on parent items
            $group->touch();
            \Auth::user()->touch();

            flash(trans('Resource created successfully'));
            return redirect()->route('groups.files.show', ['group' => $group, 'file' => $parent]);
        } else {
            flash(trans('Resource Not Created Successfully'));

            return redirect()->back()->withInput();
        }
    }

    /**
     * Store the folder in the file DB.
     *
     * @return Response
     */
    public function storeFolder(Request $request, Group $group)
    {
        $this->authorize('create-file', $group);

        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = new File();
        $file->name = $request->input('name');

        $file->item_type = File::FOLDER;
        // add group
        $file->group()->associate($group);

        // add user
        $file->user()->associate(Auth::user());

        // set parent
        $parent = $this->getParent($request);
        if ($parent) {
            $file->setParent($parent);
        }

        if ($file->save()) {
            // update activity timestamp on parent items
            $group->touch();
            \Auth::user()->touch();
            flash(trans('Resource created successfully'));
            return redirect()->route('groups.files.show', ['group' => $group, 'file' => $parent]);
        } else {
            flash(trans('Resource Not Created Successfully'));

            return redirect()->back()->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit(Group $group, File $file)
    {
        $this->authorize('update', $file);


        return view('files.edit')
            ->with('file', $file)
            ->with('allowedTags', $file->getAllowedTags())
            ->with('newTagsAllowed', $file->areNewTagsAllowed())
            ->with('selectedTags', $file->getSelectedTags())
            ->with('folders', $group->folders)
            ->with('group', $group)
            ->with('tab', 'file');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function update(Request $request, Group $group, File $file, ?File $parent = null)
    {
        $this->authorize('update', $file);

        if ($request->input('tags')) {
            $file->retag($request->input('tags'));
        } else {
            $file->detag();
        }

        if ($request->input('name')) {
            $file->name = $request->input('name');
        }

        if ($request->has('parent_id')) {
            // handle null case (aka root)
            if ($request->input('parent_id') == 'root') {
                $parent = null;
                $file->setParent(null);
            } else {
                $parent = File::find($request->input('parent_id'));
                $file->setParent($parent);
            }
        }

        if ($request->has('file')) {
            $file->addToStorage($request->file('file'));
        }

        if ($file->save()) {
            flash(trans('Resource updated successfully'));

            return redirect()->route('groups.files.show', ['group' => $group, 'parent_id' => $parent]);
        } else {
            flash(trans('Resource Not Updated Successfully'));

            return redirect()->back();
        }
    }

    public function destroyConfirm(Request $request, Group $group, File $file)
    {
        $this->authorize('delete', $file);

        return view('files.delete')
            ->with('group', $group)
            ->with('file', $file)
            ->with('tab', 'file');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Group $group, File $file)
    {
        $this->authorize('delete', $file);

        $file->delete();
        flash(trans('Resource deleted successfully'));

        return redirect()->route('groups.files.show', [$group]);
    }



    public function pin(Group $group, File $file)
    {
        $this->authorize('pin', $file);

        $file->togglePin();
        $file->timestamps = false;
        $file->save();
        flash(trans('Resource updated successfully'));
        return redirect()->back();
    }

    public function archive(Group $group, File $file)
    {
        $this->authorize('archive', $file);

        $file->toggleArchive();
        $file->timestamps = false;
        $file->save();
        flash(trans('Resource updated successfully'));
        return redirect()->back();
    }
}
