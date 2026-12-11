<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrUpdateNewsTable extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('news')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'title' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'slug' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'body' => [
                    'type' => 'TEXT',
                ],
                'image' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'draft',
                ],
                'author_id' => [
                    'type'     => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null'     => true,
                ],
                'published_by' => [
                    'type'     => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null'     => true,
                ],
                'published_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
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
            $this->forge->addUniqueKey('slug');
            $this->forge->createTable('news');

            return;
        }

        // Preserve existing tutorial `news` rows and add new workflow/upload columns if absent.
        $columnsToAdd = [
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'draft',
            ],
            'author_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'published_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'published_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ];

        $missing = [];
        foreach ($columnsToAdd as $column => $definition) {
            if (! $this->db->fieldExists($column, 'news')) {
                $missing[$column] = $definition;
            }
        }

        if ($missing !== []) {
            $this->forge->addColumn('news', $missing);
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('news')) {
            return;
        }

        foreach (['image', 'status', 'author_id', 'published_by', 'published_at', 'created_at', 'updated_at'] as $column) {
            if ($this->db->fieldExists($column, 'news')) {
                $this->forge->dropColumn('news', $column);
            }
        }
    }
}
