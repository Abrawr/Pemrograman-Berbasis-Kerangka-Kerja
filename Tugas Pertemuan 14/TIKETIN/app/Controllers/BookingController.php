<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\TicketModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class BookingController extends BaseController
{
    public function checkout(): RedirectResponse
    {
        $user         = current_user();
        $ticketTypeId = (int) $this->request->getPost('ticket_type_id');
        $quantity     = (int) $this->request->getPost('quantity');
        $method       = trim((string) $this->request->getPost('payment_method')) ?: 'QRIS';

        $allowedMethods = ['QRIS', 'VA BCA', 'Transfer Mandiri', 'Kartu Debit'];
        if (! in_array($method, $allowedMethods, true)) {
            $method = 'QRIS';
        }

        $res = (new OrderModel())->createPendingOrder((int) $user['id'], $ticketTypeId, $quantity, $method);
        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['error'] ?? 'Checkout gagal.');
        }

        return redirect()->to('/booking/payment/' . $res['order']['order_code'])
            ->with('success', 'Pesanan dibuat dan kuota dikunci sementara. Selesaikan pembayaran simulasi.');
    }

    public function payment(string $orderCode): string|RedirectResponse
    {
        $order = $this->findAuthorizedOrder($orderCode);
        if ($order['status'] === 'paid') {
            return redirect()->to('/tickets/' . $orderCode);
        }

        return view('booking/payment', [
            'title' => 'Pembayaran ' . $orderCode . ' — TIKETIN',
            'order' => $order,
        ]);
    }

    public function processPayment(string $orderCode): RedirectResponse
    {
        $order  = $this->findAuthorizedOrder($orderCode);
        $action = (string) $this->request->getPost('action');
        $model  = new OrderModel();

        if ($action === 'cancel') {
            $res = $model->cancelPendingOrder($order['order_code']);
            if (! $res['ok']) {
                return redirect()->back()->with('error', $res['error'] ?? 'Gagal membatalkan pesanan.');
            }
            return redirect()->to('/my-orders')->with('success', 'Pesanan dibatalkan dan kuota tiket telah dikembalikan.');
        }

        $method = trim((string) $this->request->getPost('payment_method')) ?: $order['payment_method'];
        $holder = trim((string) $this->request->getPost('holder_name')) ?: (current_user()['name'] ?? 'Peserta');

        $res = $model->confirmPayment($order['order_code'], $method, $holder);
        if (! $res['ok']) {
            return redirect()->back()->with('error', $res['error'] ?? 'Pembayaran gagal dikonfirmasi.');
        }

        return redirect()->to('/tickets/' . $order['order_code'])
            ->with('success', 'Pembayaran berhasil! E-Ticket QR Anda sudah terbit.');
    }

    public function myOrders(): string
    {
        $user   = current_user();
        $orders = (new OrderModel())->forCustomer((int) $user['id']);

        return view('booking/orders', [
            'title'  => 'Pesanan & Tiket Saya — TIKETIN',
            'orders' => $orders,
        ]);
    }

    public function ticket(string $orderCode): string|RedirectResponse
    {
        $order = $this->findAuthorizedOrder($orderCode);
        if ($order['status'] !== 'paid') {
            return redirect()->to('/booking/payment/' . $orderCode)
                ->with('error', 'E-Ticket hanya tersedia setelah pesanan lunas.');
        }

        $tickets = (new TicketModel())->byOrder((int) $order['id']);

        return view('booking/ticket', [
            'title'   => 'E-Ticket ' . $order['order_code'] . ' — TIKETIN',
            'order'   => $order,
            'tickets' => $tickets,
        ]);
    }

    private function findAuthorizedOrder(string $orderCode): array
    {
        $order = (new OrderModel())->findDetailedByCode($orderCode);
        $user  = current_user();
        if (! $order || ((int) $order['user_id'] !== (int) $user['id'] && ($user['role'] ?? '') !== 'admin')) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }
        return $order;
    }
}
