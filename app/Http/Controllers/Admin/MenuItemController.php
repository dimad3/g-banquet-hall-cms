<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;

class MenuItemController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'menu_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'title_ru' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'file' => 'nullable|image|dimensions:ratio=1/1',
            'description' => 'nullable|string|max:511',
            'description_ru' => 'nullable|string|max:511',
            'description_en' => 'nullable|string|max:511',
            'order' => 'required|integer|min:0|max:255',
        ]);

        $menuItem = new MenuItem;
        $menuItem->menu_id = $request->menu_id;
        $menuItem->title = $request->title;
        $menuItem->title_en = $request->title_en;
        $menuItem->title_ru = $request->title_ru;
        $menuItem->order = $request->order;
        $menuItem->description = $request->description;
        $menuItem->description_ru = $request->description_ru;
        $menuItem->description_en = $request->description_en;

        $image = $request->file('file');
        if ($image) {
            $string = hash('whirlpool', (time().mt_rand(1, 10000)));
            $fileName = $string.'.'.pathinfo($image->getClientOriginalName(), PATHINFO_EXTENSION);
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(450, 450);
            $image_resize->save(public_path('images/menu-items/'.$fileName));

            $menuItem->image = $fileName;
        }
        $menuItem->save();
        Session::flash('success', 'Ēdiens veiksmīgi pievienots');

        return back();
    }

    public function edit(Request $request, MenuItem $menuItem)
    {
        return view('admin.ajax-edit-forms.menu_item', compact('menuItem'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        if (! $menuItem->exists) {
            Session::flash('error', 'Ēdiens nebija rediģēts');

            return back();
        }

        $validatedData = $request->validate([
            'menu_id' => 'required|integer|exists:menus,id',
            'title' => 'required|string|max:255',
            'title_ru' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'file' => 'nullable|image|dimensions:ratio=1/1',
            'description' => 'nullable|string|max:511',
            'description_ru' => 'nullable|string|max:511',
            'description_en' => 'nullable|string|max:511',
            'order' => 'required|integer|min:0|max:255',
        ]);

        $menuItem->menu_id = $request->menu_id;
        $menuItem->title = $request->title;
        $menuItem->title_en = $request->title_en;
        $menuItem->title_ru = $request->title_ru;
        $menuItem->description = $request->description;
        $menuItem->description_ru = $request->description_ru;
        $menuItem->description_en = $request->description_en;
        $menuItem->order = $request->order;

        $image = $request->file('file');
        if ($image) {
            // delete img
            // $obj2 = MenuItem::find($request->id);
            if ($menuItem->image) {
                try {
                    File::delete(public_path('images/menu-items').'/'.$menuItem->image);
                } catch (\Exception $e) {
                    // Log the error or handle it as needed
                }
            }
            // replace img
            $string = hash('whirlpool', (time().mt_rand(1, 10000)));
            $fileName = $string.'.'.pathinfo($image->getClientOriginalName(), PATHINFO_EXTENSION);
            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(450, 450);
            $image_resize->save(public_path('images/menu-items/'.$fileName));

            $menuItem->image = $fileName;
        }

        $menuItem->save();

        Session::flash('success', 'Ēdiens veiksmīgi rediģēts');

        return back();
    }

    public function destroy(MenuItem $menuItem)
    {
        // delete img
        if ($menuItem->image) {
            try {
                File::delete(public_path('images/menu-items').'/'.$menuItem->image);
            } catch (\Exception $e) {
                // Log the error or handle it as needed
            }
        }

        $menuItem->delete();
        Session::flash('success', 'Ēdiens veiksmīgi dzēsts');

        return back();
    }
}
