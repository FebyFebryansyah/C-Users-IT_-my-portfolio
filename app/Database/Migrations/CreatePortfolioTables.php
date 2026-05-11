<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePortfolioTables extends Migration
{
    public function up()
    {
        // ── ADMIN ──
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('admins');

        // ── SERVICES ──
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'number'     => ['type' => 'VARCHAR', 'constraint' => 10],
            'icon'       => ['type' => 'TEXT'],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'desc'       => ['type' => 'TEXT'],
            'tags'       => ['type' => 'TEXT', 'comment' => 'JSON array'],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('services');

        // ── WORKS ──
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'desc'       => ['type' => 'TEXT'],
            'category'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'year'       => ['type' => 'VARCHAR', 'constraint' => 10],
            'url'        => ['type' => 'VARCHAR', 'constraint' => 500],
            'image'      => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'color'      => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => '#1a1a2e'],
            'progress'   => ['type' => 'INT', 'default' => 100],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('works');

        // ── EXPERIENCES ──
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'company'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'role'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'from'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'to'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'desc'       => ['type' => 'TEXT'],
            'tags'       => ['type' => 'TEXT', 'comment' => 'JSON array'],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('experiences');

        // ── MESSAGES ──
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'subject'    => ['type' => 'VARCHAR', 'constraint' => 200],
            'budget'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'message'    => ['type' => 'TEXT'],
            'is_read'    => ['type' => 'TINYINT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('messages');
    }

    public function down()
    {
        $this->forge->dropTable('admins',     true);
        $this->forge->dropTable('services',   true);
        $this->forge->dropTable('works',      true);
        $this->forge->dropTable('experiences',true);
        $this->forge->dropTable('messages',   true);
    }
}