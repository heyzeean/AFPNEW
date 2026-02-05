<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit; // 👈 ADD THIS
use Illuminate\Support\Facades\Schema;

class ReceivedController extends Controller
{
    public function index()
    {
        $documents = Schema::hasTable('documents')
            ? Document::where('status', 'received')->latest()->get()
            : collect();

        $units = Schema::hasTable('units')
            ? Unit::orderBy('name')->get()
            : collect();

        return view('received.index', [
            'documents' => $documents,
            'units'     => $units, // 👈 PASS TO VIEW
            'title'     => 'Received Documents',
        ]);
    }
}
