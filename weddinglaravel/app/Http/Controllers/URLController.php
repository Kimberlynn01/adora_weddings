<?php

namespace App\Http\Controllers;

use App\Models\FolderModel;
use App\Models\LinkModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class URLController extends Controller
{
    public function index()
    {
        return view('dashboard.url.read');
    }

    public function create()
    {
        $folders = FolderModel::where('visibility', 'public')->get();
        return view('dashboard.url.create', compact('folders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'folder_id' => 'required|exists:folder,id',
        ]);

        LinkModel::create([
            'folder_id' => $request->folder_id,
            'user_id'   => Auth::id(),
        ]);

        return redirect()
            ->route('manage.url.index')
            ->with('success', 'URL created automatically!');
    }


    public function destroy($id)
    {
        $link = LinkModel::findOrFail($id);
        $link->delete();

        return redirect()
            ->route('manage.url.index')
            ->with('success', 'URL deleted successfully!');
    }

}
