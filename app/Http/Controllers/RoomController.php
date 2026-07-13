<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function room()
    {
        $link = "https://meet.google.com/" . substr(md5(time()),0,3) . "-" . substr(md5(time()),3,4) . "-" . substr(md5(time()),7,3);

        return view('room', [
            'link' => $link,
        ]);
    }

    public function rooms($room)
    {
        return view('rooms', [
            'room' => $room,
        ]);
    }
}