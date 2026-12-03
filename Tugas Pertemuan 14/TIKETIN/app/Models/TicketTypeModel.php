<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketTypeModel extends Model
{
    protected $table            = 'ticket_types';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['event_id', 'name', 'price', 'quota', 'sold_count'];

    public function byEvent(int $eventId): array
    {
        return $this->where('event_id', $eventId)->orderBy('price', 'ASC')->findAll();
    }
}
