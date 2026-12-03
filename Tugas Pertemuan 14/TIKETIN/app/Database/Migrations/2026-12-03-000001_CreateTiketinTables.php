<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiketinTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'customer'],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'organizer_id' => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 160],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 180, 'unique' => true],
            'category'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'city'         => ['type' => 'VARCHAR', 'constraint' => 80],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 160],
            'event_date'   => ['type' => 'DATETIME'],
            'banner_path'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'  => ['type' => 'TEXT'],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'published'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('events', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'event_id'   => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'price'      => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'quota'      => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'sold_count' => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_types', true);

        $this->forge->addField([
            'id'             => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_code'     => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'user_id'        => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'event_id'       => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'ticket_type_id' => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'quantity'       => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'total_amount'   => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'payment_method' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'QRIS'],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'paid_at'        => ['type' => 'DATETIME', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('ticket_type_id', 'ticket_types', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('orders', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'      => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'event_id'      => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true],
            'ticket_code'   => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'holder_name'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'valid'],
            'checked_in_at' => ['type' => 'DATETIME', 'null' => true],
            'checked_in_by' => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('checked_in_by', 'users', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('tickets', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tickets', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('ticket_types', true);
        $this->forge->dropTable('events', true);
        $this->forge->dropTable('users', true);
    }
}
