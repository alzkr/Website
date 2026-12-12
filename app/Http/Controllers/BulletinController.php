<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use Illuminate\Support\Facades\Storage;

class BulletinController extends Controller
{
    public function index()
    {
        $bulletins = Bulletin::latest()->paginate(12);

        return view('buletin.index', compact('bulletins'));
    }

    /** Unduh PDF buletin dengan nama file yang rapi. */
    public function unduh(Bulletin $bulletin)
    {
        abort_unless($bulletin->fileTersedia(), 404, 'File buletin tidak ditemukan.');

        return Storage::disk('public')->download($bulletin->file, $bulletin->namaFileUnduhan());
    }
}
