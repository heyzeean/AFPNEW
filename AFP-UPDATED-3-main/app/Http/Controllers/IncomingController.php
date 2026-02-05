<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit;
use Illuminate\Support\Facades\Schema;

class IncomingController extends Controller
{
    public function index()
    {
        if (!Schema::hasTable('documents')) {
            return view('incoming.index', [
                'documents' => collect(),
                'units' => collect(),
                'title' => 'Incoming Documents',
            ]);
        }

        // ❌ removed senderUnit
        $documents = Document::with('receivingUnit')
            ->where('status', 'incoming')
            ->latest()
            ->get();

        // still needed for receiving dropdown
        $units = Unit::all();

        return view('incoming.index', [
            'documents' => $documents,
            'units' => $units,
            'title' => 'Incoming Documents',
        ]);
    }
}
