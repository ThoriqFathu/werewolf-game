<?php
namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlayerController extends Controller
{
    public function form()
    {
        return view('player.join');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|exists:rooms,code',
            'name' => 'required|string|max:50',
        ]);

        $room = Room::where('code', $request->code)->first();

        if ($room->status !== 'OPEN') {
            return back()->withErrors('Game sudah dimulai');
        }

        if ($room->players()->count() >= $room->max_players) {
            return back()->withErrors('Room sudah penuh');
        }

        // Cegah nama sama dalam 1 room
        if ($room->players()->where('name', $request->name)->exists()) {
            return back()->withErrors('Nama sudah dipakai');
        }

        $player = Player::create([
            'room_id' => $room->id,
            'name'    => $request->name,
            'token'   => Str::uuid(),
        ]);

        // Simpan token player di session
        session([
            'player_token' => $player->token,
        ]);

        return redirect('/card');
    }

    public function kill(Player $player)
    {

        $player->update([
            'is_alive' => false,
        ]);

        return back()->with('success', "{$player->name} telah mati");
    }

    public function revive(Player $player)
    {
        $player->update([
            'is_alive' => true,
        ]);

        return back()->with('success', "{$player->name} dihidupkan kembali");
    }
}
