<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit; // 👈 ADD
use Illuminate\Support\Facades\Schema;

class HistoryController extends Controller
{
    public function index()
    {
        $documents = Schema::hasTable('documents')
            ? Document::where('status', 'received')
                ->orderBy('updated_at', 'desc')
                ->get()
            : collect();

        $units = Schema::hasTable('units')
            ? Unit::orderBy('name')->get()
            : collect();

        return view('history.index', [
            'documents' => $documents,
            'units'     => $units, // 👈 PASS TO VIEW
            'title'     => 'Received History',
        ]);
    }
}
