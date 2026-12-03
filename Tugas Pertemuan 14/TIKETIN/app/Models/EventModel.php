<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'organizer_id',
        'title',
        'slug',
        'category',
        'city',
        'venue',
        'event_date',
        'banner_path',
        'description',
        'status',
    ];

    public function catalog(array $filters = []): array
    {
        $builder = $this->db->table('events e')
            ->select('e.*, u.name AS organizer_name, MIN(tt.price) AS min_price, COALESCE(SUM(tt.quota - tt.sold_count), 0) AS total_remaining')
            ->join('users u', 'u.id = e.organizer_id', 'left')
            ->join('ticket_types tt', 'tt.event_id = e.id', 'left')
            ->where('e.status', 'published')
            ->groupBy('e.id, u.name');

        if (! empty($filters['q'])) {
            $kw = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('e.title', $kw)
                ->orLike('e.venue', $kw)
                ->orLike('e.city', $kw)
                ->groupEnd();
        }
        if (! empty($filters['category'])) {
            $builder->where('e.category', (string) $filters['category']);
        }
        if (! empty($filters['city'])) {
            $builder->where('e.city', (string) $filters['city']);
        }

        $builder->orderBy('e.event_date', 'ASC');
        if (! empty($filters['limit'])) {
            $builder->limit((int) $filters['limit']);
        }

        return $builder->get()->getResultArray();
    }

    public function findPublishedBySlug(string $slug): ?array
    {
        $row = $this->db->table('events e')
            ->select('e.*, u.name AS organizer_name')
            ->join('users u', 'u.id = e.organizer_id', 'left')
            ->where('e.slug', $slug)
            ->where('e.status', 'published')
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    public function forPanel(?int $organizerId = null): array
    {
        $builder = $this->db->table('events e')
            ->select('e.*, u.name AS organizer_name, COALESCE(SUM(tt.quota), 0) AS total_quota, COALESCE(SUM(tt.sold_count), 0) AS total_sold')
            ->join('users u', 'u.id = e.organizer_id', 'left')
            ->join('ticket_types tt', 'tt.event_id = e.id', 'left')
            ->groupBy('e.id, u.name')
            ->orderBy('e.event_date', 'ASC');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        return $builder->get()->getResultArray();
    }

    public function categories(): array
    {
        return array_column(
            $this->db->table('events')->select('category')->distinct()->orderBy('category', 'ASC')->get()->getResultArray(),
            'category'
        );
    }

    public function cities(): array
    {
        return array_column(
            $this->db->table('events')->select('city')->distinct()->orderBy('city', 'ASC')->get()->getResultArray(),
            'city'
        );
    }
}
