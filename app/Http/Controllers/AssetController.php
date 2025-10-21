<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    //[cite_start]//error Inventory: View all asset records [cite: 13]
    public function index()
    {
        // Eager load relationships for efficiency
        $assets = Asset::with(['status', 'location', 'vendor', 'licenses'])->get();
        return response()->json($assets);
    }

    //[cite_start]//error Data Entry: Add new assets [cite: 13]
    public function store(Request $request)
    {
        // A robust validation logic should be here
        $validatedData = $request->validate([
            'DeviceName' => 'required|string|max:100',
            /*[cite_start]error*/'AssetTag' => 'required|unique:assets', // TESDA Property No. (Unique identifier) [cite: 3]
            'SerialNo' => 'required|unique:assets',
            'Manufacturer' => 'required|string',
            // ... other fields
        ]);

        $asset = Asset::create($validatedData);
        return response()->json($asset, 201);
    }

    // Inventory: View specific asset details
    public function show(Asset $asset)
    {
        return response()->json($asset->load(['status', 'location', 'vendor', 'licenses']));
    }

     /*[cite_start]error*/// Data Entry: Update non-sensitive asset details [cite: 13]
    public function update(Request $request, Asset $asset)
    {
        // A robust validation logic should be here
        $asset->update($request->all());
        return response()->json($asset);
    }

     /*[cite_start]error*/// System Administrator: Delete assets (Requires high-level permission) [cite: 13]
    public function destroy(Asset $asset)
    {
         /*[cite_start]error*/// **Note:** Real-world systems usually prefer changing the Status to 'Retired' or 'Disposed' [cite: 31]
        // rather than hard deleting.
        $asset->delete();
        return response()->json(null, 204);
    }
}