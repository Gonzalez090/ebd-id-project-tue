<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    // แสดงข้อมูลทั้งหมด
    public function index()
    {
        $players = Player::all();
        return view('players.index', compact('players'));
    }

    // หน้าเพิ่มข้อมูล
    public function create()
    {
        return view('players.create');
    }

    // บันทึกข้อมูล
    public function store(Request $request)
    {
        $request->validate([
            'first_name'     => 'required',
            'last_name'      => 'required',
            'jersey_number'  => 'nullable|integer',
            'position'       => 'nullable',
            'nationality'    => 'nullable',
            'date_of_birth'  => 'nullable|date',
            'height_cm'      => 'nullable|integer',
            'weight_kg'      => 'nullable|integer',
            'team_name'      => 'nullable',
            'league'         => 'nullable',
            'goals'          => 'nullable|integer|min:0',
            'assists'        => 'nullable|integer|min:0',
            'yellow_cards'   => 'nullable|integer|min:0',
            'red_cards'      => 'nullable|integer|min:0',
        ]);

        Player::create($request->post());

        return redirect()->route('players.index')
                         ->with('success', 'Player has been added');
    }

    // หน้าแก้ไขข้อมูล
    public function edit(Player $player)
    {
        return view('players.edit', compact('player'));
    }

    // อัปเดตข้อมูล
    public function update(Request $request, Player $player)
    {
        $request->validate([
            'first_name'     => 'required',
            'last_name'      => 'required',
            'jersey_number'  => 'nullable|integer',
            'position'       => 'nullable',
            'nationality'    => 'nullable',
            'date_of_birth'  => 'nullable|date',
            'height_cm'      => 'nullable|integer',
            'weight_kg'      => 'nullable|integer',
            'team_name'      => 'nullable',
            'league'         => 'nullable',
            'goals'          => 'nullable|integer|min:0',
            'assists'        => 'nullable|integer|min:0',
            'yellow_cards'   => 'nullable|integer|min:0',
            'red_cards'      => 'nullable|integer|min:0',
        ]);

        $player->fill($request->post())->save();

        return redirect()->route('players.index')
                         ->with('success', 'Player has been updated');
    }

    // ลบข้อมูล
    public function destroy(Player $player)
    {
        $player->delete();

        return redirect()->route('players.index')
                         ->with('success', 'Player has been deleted');
    }

    // แสดงรายละเอียดผู้เล่น 1 คน
    public function show(Player $player)
    {
    return view('players.show', compact('player'));
    }

}