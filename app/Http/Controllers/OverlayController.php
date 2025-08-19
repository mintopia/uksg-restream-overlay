<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class OverlayController extends Controller
{
    public function index()
    {
        return view('overlay', [
            'host' => Item::whereCode('host')->first(),
            'comm1' => Item::whereCode('comm1')->first(),
            'comm2' => Item::whereCode('comm2')->first(),
        ]);
    }
}
