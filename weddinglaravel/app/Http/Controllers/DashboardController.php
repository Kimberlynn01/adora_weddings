<?php

namespace App\Http\Controllers;

use App\Models\FolderModel;
use App\Models\LinkModel;
use App\Models\PhotoModel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userRoleId = $user->role_group_id;

        $CLIENT_ROLE_ID = 2;

        if ($userRoleId == $CLIENT_ROLE_ID) {

            $clientId = $user->id;

            $totalFoldersClient = FolderModel::where('user_id', $clientId)->count();

            $clientFolderIds = FolderModel::where('user_id', $clientId)->pluck('id');
            $totalPhotosClient = PhotoModel::whereIn('folder_id', $clientFolderIds)->count();

            $clientLinks = LinkModel::whereIn('folder_id', $clientFolderIds)
                                    ->with('folder')
                                    ->orderBy('created_at', 'desc')
                                    ->get();


            return view('dashboard.client.index', compact(
                'totalFoldersClient',
                'totalPhotosClient',
                'clientLinks'
            ));

        } else {
            $totalClients = User::where('role_group_id', $CLIENT_ROLE_ID)->count();
            $sevenDaysAgo = Carbon::now()->subDays(7);
            $newClients = User::where('role_group_id', $CLIENT_ROLE_ID)
                              ->where('created_at', '>=', $sevenDaysAgo)
                              ->count();

            $totalFolders = FolderModel::count();
            $totalPhotos = PhotoModel::count();
            $totalLinks = LinkModel::count();

            $recentClients = User::where('role_group_id', $CLIENT_ROLE_ID)
                                 ->orderBy('created_at', 'desc')
                                 ->take(5)
                                 ->get();

            $recentFolders = FolderModel::with('client')
                                        ->orderBy('created_at', 'desc')
                                        ->take(5)
                                        ->get();

            return view('dashboard.index', compact(
                'totalClients',
                'newClients',
                'totalFolders',
                'totalPhotos',
                'totalLinks',
                'recentClients',
                'recentFolders'
            ));
        }
    }
}
