<?php
namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoomController extends Controller
{
    public function create()
    {

        return view('room.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'max_players' => 'required|integer|min:3|max:20',
        ]);

        $room = Room::create([
            'code'        => strtoupper(Str::random(6)),
            'max_players' => $request->max_players,
            'status'      => 'OPEN',
        ]);

        return redirect("/room/{$room->id}");
    }

    public function show(Room $room)
    {
        $room->load([
            'players.role.role', // players → player_roles → roles
        ]);

        return view('room.show', compact('room'));
    }
}
