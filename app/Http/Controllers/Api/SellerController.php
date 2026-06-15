<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seller;
use Illuminate\Support\Facades\Validator;

class SellerController extends Controller
{
    public function index()
    {
        $sellers = Seller::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $sellers
        ], 200);
    }

    public function show($id)
    {
        $seller = Seller::find($id);

        if (!$seller) {
            return response()->json([
                'status' => false,
                'message' => 'Seller tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $seller
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:sellers,name',
            'email' => 'required|email|unique:sellers,email',
            'phone' => 'required',
            'address' => 'required',
            'store' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $seller = Seller::create($validator->validated());

        return response()->json([
            'status' => true,
            'message' => 'Seller berhasil dibuat',
            'data' => $seller
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $seller = Seller::find($id);

        if (!$seller) {
            return response()->json([
                'status' => false,
                'message' => 'Seller tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:sellers,name,' . $id,
            'email' => 'required|email|unique:sellers,email,' . $id,
            'phone' => 'required',
            'address' => 'required',
            'store' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $seller->update($validator->validated());

        return response()->json([
            'status' => true,
            'message' => 'Seller berhasil diupdate',
            'data' => $seller
        ], 200);
    }

    public function destroy($id)
    {
        $seller = Seller::find($id);

        if (!$seller) {
            return response()->json([
                'status' => false,
                'message' => 'Seller tidak ditemukan'
            ], 404);
        }

        $seller->delete();

        return response()->json([
            'status' => true,
            'message' => 'Seller berhasil dihapus'
        ], 200);
    }
}
