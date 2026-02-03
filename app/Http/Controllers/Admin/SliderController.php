<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SliderImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class SliderController extends Controller
{
    public function index()
    {
        ($images = SliderImage::orderBy('order')->get());

        return view('admin.slider', compact(['images']));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            // 'file' => 'required|image|dimensions:ratio=4/3',
            'file' => 'required|image',
            'order' => 'required|integer|min:0|max:255',
        ]);

        $image = $request->file('file');
        // $string = hash("whirlpool", (time() . mt_rand(1, 10000)));
        // $fileName = $string . '.' . pathinfo($image->getClientOriginalName(), PATHINFO_EXTENSION);
        // assign appropriate image name for SEO before uploading and do not change it
        // ($fileName = $image->getClientOriginalName());
        $fileName = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$image->getClientOriginalExtension();
        $image_resize = Image::make($image->getRealPath());
        // $image_resize->resize(950, 365);
        $image_resize->save(public_path('images/slider/'.$fileName));
        // dd($path = Storage::putFile(public_path('images/slider/'.$fileName), $image));

        $slider = new SliderImage;
        $slider->path = $fileName;
        $slider->order = $request->order;
        $slider->save();

        Session::flash('success', 'Attēls veiksmīgi pievienots!');

        return back();
    }

    // public function edit(Request $request, SliderImage $slider)
    // {
    //     return view('admin.ajax-edit-forms.slider_image', compact('slider'));
    // }

    public function destroy(SliderImage $slider)
    {
        File::delete(public_path('images/slider').'/'.$slider->path);
        $slider->delete();
        Session::flash('success', 'Attēls veiksmīgi dzēsts!');

        return back();
    }
}
