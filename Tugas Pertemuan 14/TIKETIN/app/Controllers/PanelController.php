<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\OrderModel;
use App\Models\TicketModel;
use App\Models\TicketTypeModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class PanelController extends BaseController
{
    public function dashboard(): string
    {
        $user        = current_user();
        $organizerId = ($user['role'] === 'organizer') ? (int) $user['id'] : null;
        $eventModel  = new EventModel();
        $orderModel  = new OrderModel();

        $events = $eventModel->forPanel($organizerId);
        $orders = $orderModel->forPanel($organizerId);

        $paidRevenue = 0;
        $paidOrders  = 0;
        foreach ($orders as $order) {
            if ($order['status'] === 'paid') {
                $paidRevenue += (int) $order['total_amount'];
                $paidOrders++;
            }
        }

        $db           = db_connect();
        $checkedCount = (int) $db->table('tickets')->where('status', 'used')->countAllResults();
        $validCount   = (int) $db->table('tickets')->where('status', 'valid')->countAllResults();

        return view('panel/dashboard', [
            'title'        => 'Dashboard Operasional — TIKETIN',
            'events'       => $events,
            'orders'       => array_slice($orders, 0, 6),
            'paidRevenue'  => $paidRevenue,
            'paidOrders'   => $paidOrders,
            'checkedCount' => $checkedCount,
            'validCount'   => $validCount,
        ]);
    }

    public function events(): string
    {
        $user        = current_user();
        $organizerId = ($user['role'] === 'organizer') ? (int) $user['id'] : null;

        return view('panel/events', [
            'title'  => 'Kelola Event & Kuota — TIKETIN',
            'events' => (new EventModel())->forPanel($organizerId),
        ]);
    }

    public function eventForm(?int $id = null): string
    {
        $event = null;
        $tiers = [];

        if ($id !== null) {
            $event = $this->findAuthorizedEvent($id);
            $tiers = (new TicketTypeModel())->byEvent($id);
        }

        return view('panel/event_form', [
            'title' => $event ? 'Edit Event — TIKETIN' : 'Tambah Event Baru — TIKETIN',
            'event' => $event,
            'tiers' => $tiers,
        ]);
    }

    public function saveEvent(): RedirectResponse
    {
        $user  = current_user();
        $id    = (int) $this->request->getPost('id');
        $title = trim((string) $this->request->getPost('title'));
        $city  = trim((string) $this->request->getPost('city'));
        $venue = trim((string) $this->request->getPost('venue'));
        $date  = trim((string) $this->request->getPost('event_date'));

        if ($title === '' || $city === '' || $venue === '' || $date === '') {
            return redirect()->back()->withInput()->with('error', 'Judul, kota, venue, dan tanggal acara wajib diisi.');
        }

        $eventModel = new EventModel();
        $tierModel  = new TicketTypeModel();

        if ($id > 0) {
            $existing = $this->findAuthorizedEvent($id);
            $slug     = $existing['slug'];
        } else {
            $slug = url_title($title, '-', true) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        }

        $banner = trim((string) $this->request->getPost('banner_path')) ?: 'assets/images/events/devsummit.svg';
        $payload = [
            'organizer_id' => $id > 0 ? (int) $existing['organizer_id'] : (int) $user['id'],
            'title'        => $title,
            'slug'         => $slug,
            'category'     => trim((string) $this->request->getPost('category')) ?: 'Konferensi',
            'city'         => $city,
            'venue'        => $venue,
            'event_date'   => str_replace('T', ' ', $date) . (strlen($date) === 16 ? ':00' : ''),
            'banner_path'  => $banner,
            'description'  => trim((string) $this->request->getPost('description')),
            'status'       => in_array($this->request->getPost('status'), ['draft', 'published', 'archived'], true)
                ? (string) $this->request->getPost('status')
                : 'published',
        ];

        if ($id > 0) {
            $eventModel->update($id, $payload);
            $eventId = $id;
        } else {
            $eventId = (int) $eventModel->insert($payload);
        }

        $tierNames  = (array) $this->request->getPost('tier_name');
        $tierPrices = (array) $this->request->getPost('tier_price');
        $tierQuotas = (array) $this->request->getPost('tier_quota');
        $tierIds    = (array) $this->request->getPost('tier_id');

        foreach ($tierNames as $idx => $tName) {
            $cleanName = trim((string) $tName);
            $price     = max(0, (int) ($tierPrices[$idx] ?? 0));
            $quota     = max(1, (int) ($tierQuotas[$idx] ?? 1));
            $tId       = (int) ($tierIds[$idx] ?? 0);

            if ($cleanName === '') {
                continue;
            }
            if ($tId > 0) {
                $tierRow = $tierModel->find($tId);
                if ($tierRow && (int) $tierRow['event_id'] === $eventId) {
                    $tierModel->update($tId, [
                        'name'  => $cleanName,
                        'price' => $price,
                        'quota' => max((int) $tierRow['sold_count'], $quota),
                    ]);
                }
            } else {
                $tierModel->insert([
                    'event_id'   => $eventId,
                    'name'       => $cleanName,
                    'price'      => $price,
                    'quota'      => $quota,
                    'sold_count' => 0,
                ]);
            }
        }

        return redirect()->to('/panel/events')->with('success', 'Data event dan kategori tiket berhasil disimpan.');
    }

    public function deleteEvent(int $id): RedirectResponse
    {
        $event = $this->findAuthorizedEvent($id);
        $db    = db_connect();
        $hasOrders = $db->table('orders')->where('event_id', $id)->countAllResults() > 0;

        if ($hasOrders) {
            (new EventModel())->update($id, ['status' => 'archived']);
            return redirect()->to('/panel/events')->with('success', 'Event "' . $event['title'] . '" memiliki riwayat order sehingga diarsipkan.');
        }

        (new EventModel())->delete($id);
        return redirect()->to('/panel/events')->with('success', 'Event "' . $event['title'] . '" berhasil dihapus.');
    }

    public function orders(): string
    {
        $user        = current_user();
        $organizerId = ($user['role'] === 'organizer') ? (int) $user['id'] : null;

        return view('panel/orders', [
            'title'  => 'Daftar Transaksi Tiket — TIKETIN',
            'orders' => (new OrderModel())->forPanel($organizerId),
        ]);
    }

    public function checkin(): string
    {
        return view('panel/checkin', [
            'title'   => 'Verifikasi Check-In Gate — TIKETIN',
            'result'  => session()->getFlashdata('checkin_result'),
            'recent'  => (new TicketModel())->recentCheckins(10),
        ]);
    }

    public function verifyCheckin(): RedirectResponse
    {
        $code   = (string) $this->request->getPost('ticket_code');
        $user   = current_user();
        $result = (new TicketModel())->performCheckin($code, (int) $user['id']);

        return redirect()->to('/panel/checkin')
            ->with('checkin_result', $result)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function users(): string
    {
        return view('panel/admin_users', [
            'title' => 'Manajemen Pengguna & Peran — TIKETIN',
            'users' => (new UserModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function updateUser(int $id): RedirectResponse
    {
        $role   = (string) $this->request->getPost('role');
        $active = ((string) $this->request->getPost('is_active') === '1') ? 1 : 0;

        if (! in_array($role, ['admin', 'organizer', 'officer', 'customer'], true)) {
            return redirect()->back()->with('error', 'Peran pengguna tidak valid.');
        }

        $me = current_user();
        if ($id === (int) $me['id'] && $active === 0) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        (new UserModel())->update($id, ['role' => $role, 'is_active' => $active]);
        return redirect()->to('/panel/users')->with('success', 'Pengaturan peran pengguna berhasil diperbarui.');
    }

    private function findAuthorizedEvent(int $id): array
    {
        $event = (new EventModel())->find($id);
        $user  = current_user();
        if (! $event || ($user['role'] === 'organizer' && (int) $event['organizer_id'] !== (int) $user['id'])) {
            throw PageNotFoundException::forPageNotFound('Event tidak ditemukan atau bukan milik Anda.');
        }
        return $event;
    }
}
