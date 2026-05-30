<?php

namespace App\Http\Controllers;

use App\Models\ProduceListing;

use Illuminate\Http\Request;

class ProductController extends Controller

{
    public function browse(Request $request)
    {
        $query = ProduceListing::with('farmer')
            ->where('status', 'available');

        // ── Search across crop, farmer name, and village ──────────────
        if ($search = trim($request->input('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('crop', 'like', "%{$search}%")
                  ->orWhereHas('farmer', function ($fq) use ($search) {
                      $fq->where('name',    'like', "%{$search}%")
                         ->orWhere('village', 'like', "%{$search}%");
                  });
            });
        }

        $listings = $query->latest()->paginate(12);

        return view('browse', compact('listings'));
    }
}
