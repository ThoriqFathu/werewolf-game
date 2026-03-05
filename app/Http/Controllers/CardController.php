<?php
namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\PlayerRole;

class CardController extends Controller
{
    public function show()
    {
        $token = session('player_token');

        if (! $token) {
            return redirect('/join')->withErrors('Session pemain tidak ditemukan');
        }

        $player = Player::where('token', $token)->first();

        if (! $player) {
            return redirect('/join')->withErrors('Pemain tidak valid');
        }

        $room = $player->room;

        if ($room->status !== 'STARTED') {
            return view('player.waiting', compact('room'));
        }

        $playerRole = PlayerRole::where('player_id', $player->id)->first();

        if (! $playerRole) {
            return back()->withErrors('Role belum dibagikan');
        }

        return view('player.card', [
            'player' => $player,
            'role'   => $playerRole->role,
        ]);
    }
}
