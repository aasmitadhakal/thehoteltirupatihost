<?php

namespace App\Http\Controllers\admin;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $menus = Menu::paginate(10);

        return view('admin.menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.menu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $input = $request->all();
        $input['seo_title'] = $request->seo_title ?? $request->title;
        $input['slug'] = $input['slug'] ? make_slug($input['slug']) : make_slug($input['title']);

        $rules = [
            'title' => 'required|min:3',
        ];
        $imagelist = ['image', 'featured_image_1', 'featured_image_2'];
        foreach ($imagelist as $image) {
            if ($request->$image != '') {
                $rules[$image] = 'image';
            }
        }
        $validator = Validator::make($input, $rules);
        if ($validator->fails()) {
            return redirect()->route('menu.create')->withInput()->withErrors($validator);
        }
        foreach ($imagelist as $image) {
            if ($request->$image != '') {
                $imageName = fileUpload($request, $image, 'menu');
                $input[$image] = $imageName;
            }
        }
        $menu = Menu::create($input);

        return redirect()->route('menu.index')->with('success', 'menu added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        //
        return view('admin.menu.edit', compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        //
        $input = $request->all();
        $input['seo_title'] = $request->seo_title ?? $request->title;
        $input['slug'] = $input['slug'] ? make_slug($input['slug']) : make_slug($input['title']);

        $rules = [

            'title' => 'required|min:3',

        ];

        $imagelist = ['image', 'featured_image_1', 'featured_image_2'];

        foreach ($imagelist as $image) {
            if ($request->$image != '') {
                $rules[$image] = 'image';
            }
        }

        $validator = Validator::make($input, $rules);

        if ($validator->fails()) {
            return redirect()->route('menu.edit', $menu)->withInput()->withErrors($validator);
        }

        foreach ($imagelist as $image) {
            if ($request->$image != '') {
                if ($menu->$image != '') {
                    $file = $menu->$image;
                    removeFile($file);
                }
                $imageName = fileUpload($request, $image, 'menu');
                $input[$image] = $imageName;
            }

            $deleteimage = 'delete'.$image;
            if (isset($input[$deleteimage]) && $input[$deleteimage] == 'on') {

                if ($menu->$image != '') {
                    $file = $menu->$image;
                    removeFile($file);
                }
                $input[$image] = null;
            }
        }
        $menu->update($input);
        return redirect()->route('menu.index')->with('success', 'Menu Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        //
        $imagelist = ['image', 'featured_image_1', 'featured_image_2'];
        foreach ($imagelist as $image) {
            if ($menu->$image != '') {
                $file = $menu->$image;
                removeFile($file);
            }
        }
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'menu Deleted successfully.');
    }
}
