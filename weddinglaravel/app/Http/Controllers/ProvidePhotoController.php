<?php

namespace App\Http\Controllers;

use App\Models\LinkModel;
use Illuminate\Http\Request;

class ProvidePhotoController extends Controller
{
    public function index($slug)
    {
        $link = LinkModel::with('folder.photos')->where('slug', $slug)->firstOrFail();

        $photos = $link->folder->photos ?? [];

        return view('foto', compact('photos','link'));
    }

}
