<?php
namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\PlayerRole;
use App\Models\Role;
use App\Models\Room;
use App\Models\RoomRoleSetting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{

    public function start(Room $room)
    {
        if ($room->status !== 'OPEN') {
            return back()->withErrors('Game sudah dimulai');
        }

        $players     = Player::where('room_id', $room->id)->get();
        $playerCount = $players->count();

        if ($playerCount < 3) {
            return back()->withErrors('Minimal 3 pemain');
        }

        $settings = RoomRoleSetting::where('room_id', $room->id)->get();

        if ($settings->isEmpty()) {
            return back()->withErrors('Setting role belum dibuat');
        }

        // 🔹 Ambil role default (Villager)
        $defaultRole = Role::where('name', 'Villager')->first();

        if (! $defaultRole) {
            return back()->withErrors('Role default (Villager) tidak ditemukan');
        }

        // 🔹 Bangun pool role dari setting
        $rolePool = [];

        foreach ($settings as $setting) {
            for ($i = 0; $i < $setting->quantity; $i++) {
                $rolePool[] = $setting->role_id;
            }
        }
        // dd($room->id, json_decode($setting));
        // 🔹 Validasi role tidak boleh lebih dari pemain
        if (count($rolePool) > $playerCount) {
            return back()->withErrors('Jumlah role melebihi jumlah pemain');
        }

        // 🔹 Isi sisa pemain dengan role default
        while (count($rolePool) < $playerCount) {
            $rolePool[] = $defaultRole->id;
        }

        shuffle($rolePool);
        $players = $players->shuffle();

        DB::transaction(function () use ($players, $rolePool, $room) {

            // Bersihkan role lama (jika reset)
            PlayerRole::whereIn('player_id', $players->pluck('id'))->delete();

            foreach ($players as $index => $player) {
                PlayerRole::create([
                    'player_id'      => $player->id,
                    'role_id'        => $rolePool[$index],
                    'role_encrypted' => Crypt::encryptString($rolePool[$index]),
                    'assigned_at'    => now(),
                ]);
            }

            $room->update([
                'status' => 'STARTED',
            ]);
        });

        return back()->with('success', 'Game dimulai! Role berhasil dibagikan');
    }

    public function reset(Room $room)
    {
        // 1. Hapus semua role pemain di room ini
        PlayerRole::whereIn('player_id', function ($query) use ($room) {
            $query->select('id')
                ->from('players')
                ->where('room_id', $room->id);
        })->delete();

        // 2. Reset status room
        $room->update([
            'status' => 'OPEN',
        ]);
        // 3. Hidupkan kembali semua pemain
        Player::where('room_id', $room->id)->update([
            'is_alive' => true,
        ]);

        return redirect()->back()->with('success', 'Game berhasil di-reset');
    }
}
