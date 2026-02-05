<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit; // 👈 ADD
use Illuminate\Support\Facades\Schema;

class OutgoingController extends Controller
{
    public function index()
    {
        $documents = Schema::hasTable('documents')
            ? Document::where('status', 'outgoing')->latest()->get()
            : collect();

        $units = Schema::hasTable('units')
            ? Unit::orderBy('name')->get()
            : collect();

        return view('outgoing.index', [
            'documents' => $documents,
            'units'     => $units, // 👈 PASS TO VIEW
            'title'     => 'Outgoing Documents',
        ]);
    }
}
