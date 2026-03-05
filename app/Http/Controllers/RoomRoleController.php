<?php
namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Room;
use App\Models\RoomRoleSetting;
use Illuminate\Http\Request;

class RoomRoleController extends Controller
{
    public function edit(Room $room)
    {
        $roles = Role::where('is_active', true)
            ->orderBy('name')
            ->get();

        $settings = RoomRoleSetting::where('room_id', $room->id)
            ->pluck('quantity', 'role_id');

        return view('room.role-setting', compact('room', 'roles', 'settings'));
    }

    public function update(Request $request, Room $room)
    {
        RoomRoleSetting::where('room_id', $room->id)->delete();

        foreach ($request->roles ?? [] as $roleId => $quantity) {
            if ($quantity > 0) {
                RoomRoleSetting::create([
                    'room_id'  => $room->id,
                    'role_id'  => $roleId,
                    'quantity' => $quantity,
                ]);
            }
        }

        return back()->with('success', 'Setting role disimpan');
    }

}
