<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Room::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:rooms',
            'name' => 'required',
            'capacity' => 'required|integer|min:1',
            'location' => 'required',
            'status' => 'nullable'
        ]);

        $room = Room::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil ditambahkan',
            'data' => $room
        ],201);
    }

    public function show($id)
    {
        return response()->json([
            'success'=>true,
            'data'=>Room::findOrFail($id)
        ]);
    }

    public function update(Request $request,$id)
    {
        $room = Room::findOrFail($id);

        $request->validate([
            'code'=>'required|unique:rooms,code,'.$id,
            'name'=>'required',
            'capacity'=>'required|integer|min:1',
            'location'=>'required'
        ]);

        $room->update($request->all());

        return response()->json([
            'success'=>true,
            'message'=>'Ruangan berhasil diupdate',
            'data'=>$room
        ]);
    }

    public function destroy($id)
    {
        Room::findOrFail($id)->delete();

        return response()->json([
            'success'=>true,
            'message'=>'Ruangan berhasil dihapus'
        ]);
    }
}