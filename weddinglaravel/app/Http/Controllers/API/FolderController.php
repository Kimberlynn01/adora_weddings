<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\FolderModel;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FolderController extends Controller
{
    public function data(Request $request)
    {
        if ($request->ajax()) {

            $query = FolderModel::withTrashed();

            return DataTables::of($query)->addIndexColumn()
                ->addColumn('status', function ($folder) {
                    if ($folder->deleted_at) {
                        $class = 'bg-warning';
                        $text = 'Deleted';
                    } else {
                        if ($folder->visibility === 'public') {
                            $class = 'bg-success';
                            $text = 'Public';
                        } else {
                            $class = 'bg-secondary';
                            $text = 'Private';
                        }
                    }
                    return "<span class=\"badge {$class}\">{$text}</span>";
                })
                   ->addColumn('action', function ($folder) {
                    $deleteUrl = route('manage.folder.destroy', $folder->id);

                    // Tombol Edit yang memicu modal
                    $editButton = '
                        <button type="button"
                                class="btn btn-info btn-sm edit-btn me-2"
                                data-id="' . $folder->id . '"
                                data-name="' . htmlspecialchars($folder->name) . '"
                                data-bs-toggle="modal"
                                data-bs-target="#editFolderModal">
                            Edit
                        </button>
                    ';

                    // Form Delete
                    $deleteForm = '
                        <form action="' . $deleteUrl . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this folder?\');" class="d-inline">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    ';

                    return $editButton . $deleteForm; // Gabungkan tombol edit dan form delete
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }

        return response()->json(['message' => 'Invalid request'], 400);
    }
}
