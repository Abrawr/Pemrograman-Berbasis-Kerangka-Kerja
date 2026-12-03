<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketTypeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class EventController extends BaseController
{
    public function index(): string
    {
        $model   = new EventModel();
        $filters = [
            'q'        => (string) $this->request->getGet('q'),
            'category' => (string) $this->request->getGet('category'),
            'city'     => (string) $this->request->getGet('city'),
        ];

        return view('events/index', [
            'title'      => 'Jelajah Event — TIKETIN',
            'events'     => $model->catalog($filters),
            'categories' => $model->categories(),
            'cities'     => $model->cities(),
            'filters'    => $filters,
        ]);
    }

    public function show(string $slug): string
    {
        $event = (new EventModel())->findPublishedBySlug($slug);
        if (! $event) {
            throw PageNotFoundException::forPageNotFound('Event tidak ditemukan atau tidak sedang tayang.');
        }

        $tiers = (new TicketTypeModel())->byEvent((int) $event['id']);

        return view('events/show', [
            'title' => $event['title'] . ' — TIKETIN',
            'event' => $event,
            'tiers' => $tiers,
        ]);
    }
}
