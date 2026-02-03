<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;

class GalleryController extends Controller
{
    public function index()
    {
        ($images = GalleryImage::orderBy('order')->get());

        return view('admin.gallery', compact(['images']));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            // 'file' => 'required|image|dimensions:ratio=4/3',
            'file' => 'required|image',
            'order' => 'required|integer|min:0|max:255',
        ]);

        $image = $request->file('file');
        $string = hash('whirlpool', (time().mt_rand(1, 10000)));
        $fileName = $string.'.'.pathinfo($image->getClientOriginalName(), PATHINFO_EXTENSION);
        $image_resize = Image::make($image->getRealPath());
        $image_resize->save(public_path('images/gallery/'.$fileName));

        $image_resize->resize(260, 180);
        $image_resize->save(public_path('images/gallery/thumbnail_'.$fileName));

        $obj = new GalleryImage;
        $obj->order = $request->order;
        $obj->path = $fileName;
        $obj->save();

        Session::flash('success', 'Attēls veiksmīgi pievienoti!');

        return back();
    }

    public function edit(Request $request, GalleryImage $gallery)
    {
        return view('admin.ajax-edit-forms.gallery_image', compact('gallery'));
    }

    public function update(Request $request, GalleryImage $gallery)
    {
        $validatedData = $request->validate([
            // 'file' => 'required|image|dimensions:ratio=4/3',
            // 'file' => 'required|image',
            'order' => 'required|integer|min:0|max:255',
        ]);

        $gallery->order = $request->order;
        $gallery->save();
        Session::flash('success', 'Secība veiksmīgi mainīta!');

        return back();
    }

    public function destroy(GalleryImage $gallery)
    {
        File::delete(public_path('images/gallery').'/thumbnail_'.$gallery->path);
        File::delete(public_path('images/gallery').'/'.$gallery->path);
        $gallery->delete();
        Session::flash('success', 'Attēls veiksmīgi dzēsts!');

        return back();
    }
}
