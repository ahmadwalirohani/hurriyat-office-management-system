<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateItemRequeset;
use App\Models\ItemInventory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(ItemInventory::with('user')->get(), 201);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): JsonResponse
    {

        return response()->json((ItemInventory::latest()->first() ?? (object) ['id' => 0])->id + 1, JsonResponse::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateItemRequeset $request)
    {

        $imagePath = null;

        $product = $request->is_update == 'true' ? ItemInventory::find($request->id) : new ItemInventory();

        if ($request->hasFile('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $photoName = 'photo' . time() . '.' . $extension;
            $photoNameToStore = '/storage/photos/' . $photoName;
            $request->file("image")->move("storage/photos", $photoName);
            $imagePath = $photoNameToStore; // Store the image in the 'public/images' directory


            $product->image = $imagePath; // Assuming you're uploading an image

        }


        $product->name = $request->name;
        $product->type = $request->type;
        $product['model'] = $request->model;
        $product->department = $request->department;
        $product->code = $request->code;
        $product->current_stock = $request->current_stock;
        $product->reserve_stock = $request->reserve_stock;
        $product->opening_stock = $request->opening_stock;
        $product->remarks = $request->remarks;
        $product->price = $request->price;
        $product->is_first_stock =  $request->is_first_stock == 'true' ? true : false;
        $product->status = $request->status == 'true' ? true : false;
        $product->created_user_id = Auth::id();  // Using Auth::id() to set the logged-in user
        $product->save();

        return response()->json(ItemInventory::with('user')->get(), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ItemInventory::destroy($id);
        return response()->json(ItemInventory::with('user')->get(), 201);

    }
}
