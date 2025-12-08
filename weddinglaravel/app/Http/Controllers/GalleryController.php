<?php

namespace App\Http\Controllers;

use App\Models\GalleryModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        return view('dashboard.gallery.read');
    }

    public function create()
    {
        return view('dashboard.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'descrtiption' => 'nullable|string',
            'image' => 'required|image|max:2048',
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        GalleryModel::create([
            'title' => $request->title,
            'descrtiption' => $request->descrtiption,
            'slug' => Str::slug($request->title) . '-' . time(),
            'image_path' => $path
        ]);

        return redirect()->route('manage.gallery.index')->with('success', 'Gallery berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $gallery = GalleryModel::findOrFail($id);
        return view('dashboard.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $gallery = GalleryModel::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'descrtiption' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'descrtiption' => $request->descrtiption,
            'slug' => Str::slug($request->title) . '-' . time(),
        ];

        if ($request->hasFile('image')) {
            // hapus file lama
            if ($gallery->image_path && file_exists(storage_path('app/public/' . $gallery->image_path))) {
                unlink(storage_path('app/public/' . $gallery->image_path));
            }
            $data['image_path'] = $request->file('image')->store('gallery', 'public');
        }

        $gallery->update($data);

        return redirect()->route('manage.gallery.index')->with('success', 'Gallery berhasil diupdate!');
    }

    public function destroy($id)
    {
        $gallery = GalleryModel::findOrFail($id);
        // hapus file
        if ($gallery->image_path && file_exists(storage_path('app/public/' . $gallery->image_path))) {
            unlink(storage_path('app/public/' . $gallery->image_path));
        }
        $gallery->delete();

        return redirect()->route('manage.gallery.index')->with('success', 'Gallery berhasil dihapus!');
    }


}
