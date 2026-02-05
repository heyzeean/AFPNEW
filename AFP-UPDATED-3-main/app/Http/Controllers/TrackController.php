<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Facades\Schema;

class TrackController extends Controller
{
    public function index()
    {
        $documents = Schema::hasTable('documents')
            ? Document::latest()->get()
            : collect();

        return view('track.index', [
            'documents' => $documents,
            'title' => 'Track Documents',
        ]);
    }
}
