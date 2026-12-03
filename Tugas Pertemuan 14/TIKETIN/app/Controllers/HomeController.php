<?php

namespace App\Controllers;

use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        $events = (new EventModel())->catalog(['limit' => 6]);
        return view('home', [
            'title'  => 'TIKETIN — Platform Pemesanan Tiket & E-Ticket Event',
            'events' => $events,
        ]);
    }
}
