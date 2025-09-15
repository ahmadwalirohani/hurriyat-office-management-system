<?php

namespace App\Http\Controllers;

use App\Models\ItemInventory;
use App\Models\ItemReceive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ItemReceiveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'quantity' => 'required|min:1|numeric',
            'price' => 'required|min:1|numeric',
            'item_id' => 'required|min:1|numeric',
        ]);
        DB::beginTransaction();


        $receive = $request->is_update ? ItemReceive::find($request->id) : new ItemReceive();
        $receive->item_id = $request->item_id;
        $receive->quantity = $request->quantity;
        $receive->price = $request->price;
        $receive->remarks = $request->remarks;
        $receive->created_user_id = Auth::id();
        $receive->save();

        $Item = ItemInventory::find($request->item_id);
        $Item->current_stock += $request->float('quantity');
        $Item->price = $request->float('price');
        $Item->save();

        DB::commit();



        return response()->json(
            ItemReceive::with('user')->whereItemId($request->item_id)->get()
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            ItemReceive::with('user')->whereItemId($id)->get()
        );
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
        $item_id = ItemReceive::find($id);

        $item = ItemInventory::find($item_id->item_id);
        $item->current_stock -= $item_id->quantity;
        $item->save();

        ItemReceive::destroy($id);

        

        return response()->json(
            ItemReceive::with('user')->whereItemId($item_id->item_id)->get()
        );
    }
}
