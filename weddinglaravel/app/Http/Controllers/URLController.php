<?php

namespace App\Http\Controllers;

use App\Models\FolderModel;
use App\Models\LinkModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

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

        $user = Auth::user();

        $link = LinkModel::create([
            'folder_id'         => $request->folder_id,
            'user_id'           => $user->id,
            'send_wa'           => $request->send_wa ?? 0,
        ]);

        $fullUrl = url("/url/" . $link->slug);

        if ($link->send_wa == 1) {

           $phone = $user->phone;

            $qrPath = public_path('qr/' . $link->generate_qr_code);

            $fullUrl = url("/url/" . $link->slug);

            Http::attach(
                'file',
                file_get_contents($qrPath),
                $link->generate_qr_code
            )->post('http://localhost:3000/send-message-image', [
                'number' => $phone,
                'caption' => "Halo {$user->name}, QR kamu sudah dibuat!\n\n{$fullUrl}"
            ]);
        }

        return redirect()
            ->route('manage.url.index')
            ->with('success', 'URL created automatically!');
    }



    public function destroy($id)
    {
        $link = LinkModel::findOrFail($id);

        if ($link->generate_qr_code && file_exists(public_path('qr/' . $link->generate_qr_code))) {
            unlink(public_path('qr/' . $link->generate_qr_code));
        }

        $link->delete();

        return redirect()
            ->route('manage.url.index')
            ->with('success', 'URL deleted successfully!');
    }

}
