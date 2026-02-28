<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateIncomesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'description' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            // nullable – only set when income is tied to a product restock
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
            ],
            // how many units were added to stock for this income
            'stock_qty' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'default'    => null,
            ],
            'income_date' => [
                'type' => 'DATE',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('income_date');          // index for date queries
        $this->forge->addForeignKey(
            'product_id', 'products', 'id',
            'SET NULL', 'CASCADE'                     // if product deleted, keep income but clear link
        );

        $this->forge->createTable('incomes');
    }

    public function down(): void
    {
        $this->forge->dropTable('incomes', true);
    }
}