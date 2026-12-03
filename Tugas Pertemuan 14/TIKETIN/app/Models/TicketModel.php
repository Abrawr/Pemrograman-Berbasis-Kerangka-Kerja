<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table            = 'tickets';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_id',
        'event_id',
        'ticket_code',
        'holder_name',
        'status',
        'checked_in_at',
        'checked_in_by',
    ];

    public function byOrder(int $orderId): array
    {
        return $this->where('order_id', $orderId)->orderBy('id', 'ASC')->findAll();
    }

    public function findDetailedByCode(string $ticketCode): ?array
    {
        $row = $this->db->table('tickets t')
            ->select('t.*, o.order_code, o.status AS order_status, e.title AS event_title, e.venue, e.event_date, tt.name AS tier_name, u.name AS officer_name')
            ->join('orders o', 'o.id = t.order_id')
            ->join('events e', 'e.id = t.event_id')
            ->join('ticket_types tt', 'tt.id = o.ticket_type_id')
            ->join('users u', 'u.id = t.checked_in_by', 'left')
            ->where('t.ticket_code', strtoupper(trim($ticketCode)))
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    /**
     * Checks in a valid ticket once; rejects reused, unpaid, or cancelled codes.
     *
     * @return array{ok:bool, message:string, ticket?:array}
     */
    public function performCheckin(string $ticketCode, int $officerId): array
    {
        $normalized = strtoupper(trim($ticketCode));
        if ($normalized === '') {
            return ['ok' => false, 'message' => 'Masukkan kode tiket terlebih dahulu.'];
        }

        $ticket = $this->findDetailedByCode($normalized);
        if (! $ticket) {
            return ['ok' => false, 'message' => 'Kode tiket "' . $normalized . '" tidak ditemukan dalam sistem.'];
        }

        if (($ticket['order_status'] ?? '') !== 'paid') {
            return ['ok' => false, 'message' => 'Pesanan untuk tiket ini belum berstatus lunas (paid).', 'ticket' => $ticket];
        }

        if ($ticket['status'] === 'used') {
            return [
                'ok'      => false,
                'message' => 'DITOLAK: Tiket ' . $normalized . ' sudah digunakan pada ' . $ticket['checked_in_at'] . '.',
                'ticket'  => $ticket,
            ];
        }

        if ($ticket['status'] !== 'valid') {
            return ['ok' => false, 'message' => 'Tiket berstatus tidak aktif (' . $ticket['status'] . ').', 'ticket' => $ticket];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('tickets')
            ->where('id', $ticket['id'])
            ->where('status', 'valid')
            ->update([
                'status'        => 'used',
                'checked_in_at' => $now,
                'checked_in_by' => $officerId,
                'updated_at'    => $now,
            ]);

        if ($this->db->affectedRows() < 1) {
            return ['ok' => false, 'message' => 'Tiket baru saja dipindai oleh petugas lain.', 'ticket' => $this->findDetailedByCode($normalized)];
        }

        return [
            'ok'      => true,
            'message' => 'CHECK-IN BERHASIL: Pemegang ' . $ticket['holder_name'] . ' diizinkan masuk.',
            'ticket'  => $this->findDetailedByCode($normalized),
        ];
    }

    public function recentCheckins(int $limit = 10): array
    {
        return $this->db->table('tickets t')
            ->select('t.ticket_code, t.holder_name, t.status, t.checked_in_at, e.title AS event_title, u.name AS officer_name')
            ->join('events e', 'e.id = t.event_id')
            ->join('users u', 'u.id = t.checked_in_by', 'left')
            ->orderBy('CASE WHEN t.checked_in_at IS NULL THEN 1 ELSE 0 END', 'ASC', false)
            ->orderBy('t.checked_in_at', 'DESC')
            ->orderBy('t.id', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
