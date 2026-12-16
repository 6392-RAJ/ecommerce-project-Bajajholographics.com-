<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SlabController extends Controller
{

    public function index()
    {
      
        $slabs = DB::table('tax_slab_master')
            ->orderByRaw("Case name When 'GST 5%' then 1 WHEN 'GST 12%' Then 2 When 'GST 18%' Then 3 When 'GST 28%' Then 4  ELSE 5 
                END ASC")->get();
        return view('admin.slab.index', compact('slabs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'cgst' => 'required|numeric|min:0|max:100',
            'sgst' => 'required|numeric|min:0|max:100',
            'igst' => 'required|numeric|min:0|max:100',
            'status' => 'required|boolean',
        ]);

        $name = trim($request->name);
        $exists = DB::table('tax_slab_master')
            ->whereRaw('LOWER(TRIM(name)) = ?', [
                strtolower($name)
            ])
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Slab already exists.'
            ], 409);
        }

        $cgst = (float) $request->cgst;
        $sgst = (float) $request->sgst;
        $igst = (float) $request->igst;

        if (round($cgst + $sgst, 2) != round($igst, 2)) {
            return response()->json([
                'status' => false,
                'message' => 'IGST must be equal to CGST + SGST.'
            ], 422);
        }

        DB::table('tax_slab_master')->insert([
            'name' => $name,
            'cgst' => $cgst,
            'sgst' => $sgst,
            'igst' => $igst,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        return response()->json([
            'status' => true,
            'message' => 'Slab added successfully.'
        ]);
    }

    public function edit($id)
    {
        $slab = DB::table('tax_slab_master')
            ->where('id', $id)
            ->first();
    
        return response()->json([
            'status' => true,
            'id' => $id,
            'data' => $slab
        ]);
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'cgst' => 'required|numeric|min:0|max:100',
            'sgst' => 'required|numeric|min:0|max:100',
            'igst' => 'required|numeric|min:0|max:100',
            'status' => 'required|boolean',
        ]);

        $slab = DB::table('tax_slab_master')
            ->where('id', $id)
            ->first();

        if (!$slab) {
            return response()->json([
                'status' => false,
                'message' => 'Slab not found.'
            ], 404);
        }

        $name = trim($request->name);

        $exists = DB::table('tax_slab_master')
            ->whereRaw('LOWER(TRIM(name)) = ?', [
                strtolower($name)
            ])
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Slab already exists.'
            ], 409);
        }

        $cgst = (float) $request->cgst;
        $sgst = (float) $request->sgst;
        $igst = (float) $request->igst;

        if (round($cgst + $sgst, 2) != round($igst, 2)) {
            return response()->json([
                'status' => false,
                'message' => 'IGST must be equal to CGST + SGST.'
            ], 422);
        }

        DB::table('tax_slab_master')
            ->where('id', $id)
            ->update([
                'name' => $name,
                'cgst' => $cgst,
                'sgst' => $sgst,
                'igst' => $igst,
                'status' => $request->status,
                'updated_at' => now(),
            ]);


        return response()->json([
            'status' => true,
            'message' => 'Slab updated successfully.'
        ]);
    }

    public function destroy($id)
    {
        $slab = DB::table('tax_slab_master')
            ->where('id', $id)
            ->first();

        if (!$slab) {
            return response()->json([
                'status' => false,
                'message' => 'Slab not found.'
            ], 404);
        }


        $used = DB::table('products')
            ->where('id', $id)
            ->exists();

        if ($used) {
            return response()->json([
                'status' => false,
                'message' => 'This slab is already assigned to a product and cannot be deleted.'
            ], 409);
        }


        DB::table('tax_slab_master')
            ->where('id', $id)
            ->delete();


        return response()->json([
            'status' => true,
            'message' => 'Slab deleted successfully.'
        ]);
    }

    public function updateStatus($id)
    {
        $slab = DB::table('tax_slab_master')
            ->where('id', $id)
            ->first();

        if (!$slab) {
            return response()->json([
                'status' => false,
                'message' => 'Slab not found.'
            ], 404);
        }


        $newStatus = $slab->status == 1 ? 0 : 1;


        DB::table('tax_slab_master')
            ->where('id', $id)
            ->update([
                'status' => $newStatus,
                'updated_at' => now(),
            ]);


        return response()->json([
            'status' => true,
            'message' => $newStatus
                ? 'Slab activated successfully.'
                : 'Slab deactivated successfully.',
            'new_status' => $newStatus
        ]);
    }
}