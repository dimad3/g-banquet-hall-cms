<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TranslationController extends Controller
{
    public function index(Request $request)
    {
        ($translations = Translation::orderBy('order')->get());

        return view('admin.translations', compact(['translations']));
    }

    public function update(Request $request, Translation $translation)
    {
        $this->validate($request, ['id' => 'required']);

        $translation->lv = $request->lv;
        $translation->ru = $request->ru;
        $translation->en = $request->en;
        $translation->order = $request->order;
        $translation->save();
        Session::flash('success', 'Tūlkojums veiksmīgi mainīts!');

        return back();
    }
}
