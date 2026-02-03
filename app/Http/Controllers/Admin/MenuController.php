<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class MenuController extends Controller
{
    public function index()
    {
        ($menus = Menu::with('menuItems')->orderBy('order')->get());

        return view('admin.menus', compact(['menus']));
    }

    public function store(Request $request)
    {
        $this->validate($request, ['title' => 'required']);
        $obj = new Menu;
        $obj->title = $request->title;
        $obj->title_ru = $request->title_ru;
        $obj->title_en = $request->title_en;
        $obj->order = $request->order;
        $obj->save();
        Session::flash('success', 'Ēdienkarte veiksmīgi izveidota!');

        return back();
    }

    public function edit(Request $request, Menu $menu)
    {
        return view('admin.ajax-edit-forms.menu', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->title = $request->title;
        $menu->title_ru = $request->title_ru;
        $menu->title_en = $request->title_en;
        $menu->order = $request->order;
        $menu->save();
        Session::flash('success', 'Ēdienkarte veiksmīgi labota!');

        return redirect()->route('admin.menus.index');
    }

    public function destroy(Menu $menu)
    {
        // delete all menu items
        foreach (MenuItem::where('menu_id', $menu->id)->get() as $menuItem) {
            if ($menuItem->image) {
                File::delete(public_path('images/menu-items').'/'.$menuItem->image);
            }
            // on delete cascade is set in db
            // $menuItem->delete();
        }

        $menu->delete();
        Session::flash('success', 'Ēdienkarte veiksmīgi dzēsta');

        return back();
    }
}
