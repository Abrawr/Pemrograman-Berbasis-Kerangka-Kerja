<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_code',
        'user_id',
        'event_id',
        'ticket_type_id',
        'quantity',
        'total_amount',
        'payment_method',
        'status',
        'paid_at',
    ];

    /**
     * Reserves quota and creates a pending order inside a DB transaction.
     *
     * @return array{ok:bool, error?:string, order?:array}
     */
    public function createPendingOrder(int $userId, int $ticketTypeId, int $quantity, string $paymentMethod): array
    {
        if ($quantity < 1 || $quantity > 10) {
            return ['ok' => false, 'error' => 'Jumlah tiket per transaksi harus antara 1 sampai 10.'];
        }

        $this->db->transBegin();
        $tier = $this->db->table('ticket_types tt')
            ->select('tt.*, e.status AS event_status')
            ->join('events e', 'e.id = tt.event_id')
            ->where('tt.id', $ticketTypeId)
            ->get()
            ->getRowArray();

        if (! $tier || ($tier['event_status'] ?? '') !== 'published') {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Kategori tiket atau event tidak tersedia.'];
        }

        $remaining = (int) $tier['quota'] - (int) $tier['sold_count'];
        if ($remaining < $quantity) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Sisa kuota tidak mencukupi (tersisa ' . max(0, $remaining) . ' tiket).'];
        }

        $now       = date('Y-m-d H:i:s');
        $orderCode = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $total     = (int) $tier['price'] * $quantity;

        $this->db->table('ticket_types')
            ->where('id', $ticketTypeId)
            ->set('sold_count', 'sold_count + ' . $quantity, false)
            ->set('updated_at', $now)
            ->update();

        $this->db->table('orders')->insert([
            'order_code'     => $orderCode,
            'user_id'        => $userId,
            'event_id'       => (int) $tier['event_id'],
            'ticket_type_id' => $ticketTypeId,
            'quantity'       => $quantity,
            'total_amount'   => $total,
            'payment_method' => $paymentMethod,
            'status'         => 'pending',
            'paid_at'        => null,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        $orderId = (int) $this->db->insertID();
        if ($this->db->transStatus() === false || $orderId < 1) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Gagal membuat pesanan. Silakan coba lagi.'];
        }

        $this->db->transCommit();
        return ['ok' => true, 'order' => $this->findDetailedByCode($orderCode)];
    }

    /**
     * Marks a pending order as paid and issues N individual QR e-tickets.
     *
     * @return array{ok:bool, error?:string}
     */
    public function confirmPayment(string $orderCode, string $paymentMethod, string $holderPrefix): array
    {
        $this->db->transBegin();
        $order = $this->db->table('orders')->where('order_code', $orderCode)->get()->getRowArray();

        if (! $order) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Pesanan tidak ditemukan.'];
        }
        if ($order['status'] === 'paid') {
            $this->db->transCommit();
            return ['ok' => true];
        }
        if ($order['status'] !== 'pending') {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Pesanan sudah dibatalkan dan tidak dapat dibayar.'];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('orders')->where('id', $order['id'])->update([
            'payment_method' => $paymentMethod,
            'status'         => 'paid',
            'paid_at'        => $now,
            'updated_at'     => $now,
        ]);

        $qty        = (int) $order['quantity'];
        $ticketRows = [];
        for ($i = 1; $i <= $qty; $i++) {
            $ticketRows[] = [
                'order_id'      => (int) $order['id'],
                'event_id'      => (int) $order['event_id'],
                'ticket_code'   => 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3))),
                'holder_name'   => $holderPrefix . ' #' . $i,
                'status'        => 'valid',
                'checked_in_at' => null,
                'checked_in_by' => null,
                'created_at'    => $now,
                'updated_at'    => $now,
            ];
        }
        $this->db->table('tickets')->insertBatch($ticketRows);

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Terjadi kesalahan saat menerbitkan E-Ticket.'];
        }

        $this->db->transCommit();
        return ['ok' => true];
    }

    /**
     * Cancels a pending order and restores ticket_types quota.
     */
    public function cancelPendingOrder(string $orderCode): array
    {
        $this->db->transBegin();
        $order = $this->db->table('orders')->where('order_code', $orderCode)->get()->getRowArray();
        if (! $order || $order['status'] !== 'pending') {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Hanya pesanan berstatus pending yang dapat dibatalkan.'];
        }

        $now = date('Y-m-d H:i:s');
        $tier = $this->db->table('ticket_types')->where('id', $order['ticket_type_id'])->get()->getRowArray();
        $newSold = $tier ? max(0, (int) $tier['sold_count'] - (int) $order['quantity']) : 0;

        $this->db->table('orders')->where('id', $order['id'])->update([
            'status'     => 'cancelled',
            'updated_at' => $now,
        ]);
        $this->db->table('ticket_types')->where('id', $order['ticket_type_id'])->update([
            'sold_count' => $newSold,
            'updated_at' => $now,
        ]);

        $this->db->transCommit();
        return ['ok' => true];
    }

    public function findDetailedByCode(string $orderCode): ?array
    {
        $row = $this->db->table('orders o')
            ->select('o.*, e.title AS event_title, e.slug AS event_slug, e.venue, e.city, e.event_date, tt.name AS tier_name, tt.price AS unit_price, u.name AS buyer_name, u.email AS buyer_email')
            ->join('events e', 'e.id = o.event_id')
            ->join('ticket_types tt', 'tt.id = o.ticket_type_id')
            ->join('users u', 'u.id = o.user_id')
            ->where('o.order_code', $orderCode)
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    public function forCustomer(int $userId): array
    {
        return $this->db->table('orders o')
            ->select('o.*, e.title AS event_title, e.slug AS event_slug, e.city, e.event_date, tt.name AS tier_name')
            ->join('events e', 'e.id = o.event_id')
            ->join('ticket_types tt', 'tt.id = o.ticket_type_id')
            ->where('o.user_id', $userId)
            ->orderBy('o.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function forPanel(?int $organizerId = null): array
    {
        $builder = $this->db->table('orders o')
            ->select('o.*, e.title AS event_title, tt.name AS tier_name, u.name AS buyer_name, u.email AS buyer_email')
            ->join('events e', 'e.id = o.event_id')
            ->join('ticket_types tt', 'tt.id = o.ticket_type_id')
            ->join('users u', 'u.id = o.user_id')
            ->orderBy('o.created_at', 'DESC');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        return $builder->get()->getResultArray();
    }
}
