<?php

namespace App\Http\Controllers;

use App\Events\OverlayUpdatedEvent;
use App\Http\Requests\AdminRequest;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin', [
            'host' => Item::whereCode('host')->first(),
            'comm1' => Item::whereCode('comm1')->first(),
            'comm2' => Item::whereCode('comm2')->first(),
        ]);
    }

    public function store(AdminRequest $request)
    {
        $host = Item::whereCode('host')->first();
        $host->name = $request->input('host');
        $host->pronouns = $request->input('host_pronouns', );
        $host->save();
        $comm1 = Item::whereCode('comm1')->first();
        $comm1->name = $request->input('comm1');
        $comm1->pronouns = $request->input('comm1_pronouns');
        $comm1->save();
        $comm2 = Item::whereCode('comm2')->first();
        $comm2->name = $request->input('comm2');
        $comm2->pronouns = $request->input('comm2_pronouns');
        $comm2->save();

        OverlayUpdatedEvent::dispatch($host, $comm1, $comm2);

        return response()->redirectToRoute('admin');
    }
}
