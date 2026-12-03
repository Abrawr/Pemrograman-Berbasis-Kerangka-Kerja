<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('tickets')->where('id >', 0)->delete();
        $this->db->table('orders')->where('id >', 0)->delete();
        $this->db->table('ticket_types')->where('id >', 0)->delete();
        $this->db->table('events')->where('id >', 0)->delete();
        $this->db->table('users')->where('id >', 0)->delete();

        $users = [
            [
                'id'            => 1,
                'name'          => 'Abrar Admin',
                'email'         => 'admin@tiketin.test',
                'password_hash' => password_hash('Admin123!', PASSWORD_BCRYPT),
                'role'          => 'admin',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 2,
                'name'          => 'Nadia Organizer',
                'email'         => 'organizer@tiketin.test',
                'password_hash' => password_hash('Organizer123!', PASSWORD_BCRYPT),
                'role'          => 'organizer',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 3,
                'name'          => 'Bagas Petugas Gate',
                'email'         => 'officer@tiketin.test',
                'password_hash' => password_hash('Officer123!', PASSWORD_BCRYPT),
                'role'          => 'officer',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 4,
                'name'          => 'Raka Customer',
                'email'         => 'customer@tiketin.test',
                'password_hash' => password_hash('Customer123!', PASSWORD_BCRYPT),
                'role'          => 'customer',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        $events = [
            [
                'id'           => 1,
                'organizer_id' => 2,
                'title'        => 'ITS DevSummit 2027: Full-Stack & AI Frameworks',
                'slug'         => 'its-devsummit-2027',
                'category'     => 'Konferensi',
                'city'         => 'Surabaya',
                'venue'        => 'Graha Sepuluh Nopember ITS',
                'event_date'   => '2027-02-14 09:00:00',
                'banner_path'  => 'assets/images/events/devsummit.svg',
                'description'  => 'Konferensi rekayasa perangkat lunak tahunan dengan sesi arsitektur PHP modern, Laravel, CodeIgniter 4, sistem terdistribusi, dan uji beban aplikasi web.',
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 2,
                'organizer_id' => 2,
                'title'        => 'Senandung Pesisir Music Fest',
                'slug'         => 'senandung-pesisir-fest',
                'category'     => 'Konser',
                'city'         => 'Surabaya',
                'venue'        => 'Kenjeran Amphitheater Park',
                'event_date'   => '2027-03-06 18:30:00',
                'banner_path'  => 'assets/images/events/music-fest.svg',
                'description'  => 'Festival musik tepi pantai menampilkan dua panggung utama dengan tata suara spasial, instalasi cahaya, dan zona kuliner lokal.',
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 3,
                'organizer_id' => 2,
                'title'        => 'Surabaya Cloud & Security Workshop',
                'slug'         => 'surabaya-cloud-security-workshop',
                'category'     => 'Seminar',
                'city'         => 'Surabaya',
                'venue'        => 'Tower 2 Lt. 6 Kampus Sukolilo',
                'event_date'   => '2027-01-25 13:00:00',
                'banner_path'  => 'assets/images/events/cloud-security.svg',
                'description'  => 'Lokakarya intensif pengamanan aplikasi web, perlindungan CSRF/XSS, manajemen sesi berbasis peran, dan audit kuota transaksi.',
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 4,
                'organizer_id' => 2,
                'title'        => 'Nusantara Night Run 10K',
                'slug'         => 'nusantara-night-run-10k',
                'category'     => 'Olahraga',
                'city'         => 'Malang',
                'venue'        => 'Simpang Balapan Boulevard',
                'event_date'   => '2027-04-10 19:00:00',
                'banner_path'  => 'assets/images/events/night-run.svg',
                'description'  => 'Lari malam 10 kilometer dengan penanda reflektif di sepanjang lintasan kota, lengkap dengan medali penamat dan paket hidrasi.',
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 5,
                'organizer_id' => 2,
                'title'        => 'Java Design & Product Expo',
                'slug'         => 'java-design-product-expo',
                'category'     => 'Festival',
                'city'         => 'Bandung',
                'venue'        => 'Sabuga Convention Hall',
                'event_date'   => '2027-05-02 10:00:00',
                'banner_path'  => 'assets/images/events/design-expo.svg',
                'description'  => 'Pameran desain antarmuka, sistem desain digital, dan diskusi panel bersama desainer produk dari berbagai perusahaan teknologi.',
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 6,
                'organizer_id' => 2,
                'title'        => 'Jakarta Indie Game Showcase',
                'slug'         => 'jakarta-indie-game-showcase',
                'category'     => 'Festival',
                'city'         => 'Jakarta',
                'venue'        => 'M Bloc Creative Space',
                'event_date'   => '2027-05-18 11:00:00',
                'banner_path'  => 'assets/images/events/game-showcase.svg',
                'description'  => 'Etalase gim independen Nusantara dengan stan uji coba langsung, sesi bedah arsitektur server multipemain, dan lokakarya grafis.',
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];
        $this->db->table('events')->insertBatch($events);

        $tiers = [
            ['id' => 1, 'event_id' => 1, 'name' => 'Mahasiswa / Reguler', 'price' => 125000, 'quota' => 200, 'sold_count' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'event_id' => 1, 'name' => 'Pro Pass + Workshop', 'price' => 350000, 'quota' => 60,  'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'event_id' => 2, 'name' => 'Festival Standing',   'price' => 275000, 'quota' => 500, 'sold_count' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'event_id' => 2, 'name' => 'VIP Tribun',          'price' => 650000, 'quota' => 120, 'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'event_id' => 3, 'name' => 'Peserta Umum',        'price' => 95000,  'quota' => 100, 'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'event_id' => 3, 'name' => 'Tim Engineering (3)', 'price' => 240000, 'quota' => 30,  'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'event_id' => 4, 'name' => 'Starter Pack 10K',    'price' => 185000, 'quota' => 350, 'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'event_id' => 4, 'name' => 'VIP Runner Lounge',   'price' => 320000, 'quota' => 80,  'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'event_id' => 5, 'name' => 'Day Pass',            'price' => 150000, 'quota' => 250, 'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10,'event_id' => 5, 'name' => 'Design Studio Pass',  'price' => 420000, 'quota' => 75,  'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11,'event_id' => 6, 'name' => 'Playtester Pass',     'price' => 85000,  'quota' => 300, 'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12,'event_id' => 6, 'name' => 'Creator Circle',      'price' => 210000, 'quota' => 90,  'sold_count' => 0, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('ticket_types')->insertBatch($tiers);

        $orders = [
            [
                'id'             => 1,
                'order_code'     => 'ORD-20261203-1001',
                'user_id'        => 4,
                'event_id'       => 1,
                'ticket_type_id' => 1,
                'quantity'       => 2,
                'total_amount'   => 250000,
                'payment_method' => 'QRIS',
                'status'         => 'paid',
                'paid_at'        => $now,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 2,
                'order_code'     => 'ORD-20261203-1002',
                'user_id'        => 4,
                'event_id'       => 2,
                'ticket_type_id' => 3,
                'quantity'       => 1,
                'total_amount'   => 275000,
                'payment_method' => 'VA BCA',
                'status'         => 'paid',
                'paid_at'        => $now,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];
        $this->db->table('orders')->insertBatch($orders);

        $tickets = [
            [
                'id'            => 1,
                'order_id'      => 1,
                'event_id'      => 1,
                'ticket_code'   => 'TKT-20261203-0001',
                'holder_name'   => 'Raka Customer #1',
                'status'        => 'valid',
                'checked_in_at' => null,
                'checked_in_by' => null,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 2,
                'order_id'      => 1,
                'event_id'      => 1,
                'ticket_code'   => 'TKT-20261203-0002',
                'holder_name'   => 'Raka Customer #2',
                'status'        => 'valid',
                'checked_in_at' => null,
                'checked_in_by' => null,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 3,
                'order_id'      => 2,
                'event_id'      => 2,
                'ticket_code'   => 'TKT-20261203-0003',
                'holder_name'   => 'Raka Customer #1',
                'status'        => 'used',
                'checked_in_at' => $now,
                'checked_in_by' => 3,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $this->db->table('tickets')->insertBatch($tickets);
    }
}
