<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use APP\Models\Form as Forms;
class Form extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'=>[
                'type'=>'INT',
                'constraint'=>5,
                'unsigned'=>true,
                'autoincrement'=>true
            ],
            'text'=>[
                'type'=>'INT',
                'constraint'=>255,
               
            ],
            'password'=>[
                'type'=>'INT',
                'constraint'=>255,
            ],
            'email'=>[
                'type'=>'INT',
                'constraint'=>255,
            ]
           

            ]);
             $this->forge->addKey('id',true);
             $this->forge->createTable('forms');

    }

    public function down()
    {
        $this->forge->dropTable('forms');
    }
}
