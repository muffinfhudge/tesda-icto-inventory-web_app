<?php

use App\Models\License;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    /*[cite_start]*/// License: View all license records [cite: 16]
    public function index()
    {
        $licenses = License::with('vendor')->get();
        return response()->json($licenses);
    }

    /*[cite_start]*/// License: Add new licenses [cite: 16]
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'SoftwareName' => 'required|string|max:150',
            /*[cite_start]*/'LicenseKey' => 'required|string', // Store securely [cite: 7]
            /*[cite_start]*/'ExpirationDate' => 'nullable|date', // Track Expiration Dates [cite: 7]
            // ... other fields
        ]);

        $license = License::create($validatedData);
        return response()->json($license, 201);
    }

    // License: View specific license details
    public function show(License $license)
    {
        return response()->json($license->load('vendor'));
    }

    /*[cite_start]*/// License: Edit license details [cite: 16]
    public function update(Request $request, License $license)
    {
        $license->update($request->all());
        return response()->json($license);
    }

    /*[cite_start]*/// License: Delete licenses (Requires high-level permission) [cite: 16]
    public function destroy(License $license)
    {
        $license->delete();
        return response()->json(null, 204);
    }
}