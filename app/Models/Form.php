<?php

namespace App\Models;

use CodeIgniter\Model;

class Form extends Model
{
    protected $table            = 'forms';
    protected $allowedFields=['text','email','password'];

    public function get_data(){

        $this->model->findAll();

    }


    public function create_form($data){


        $this->model->create($data);


    }
    public function update_form($id,$data){
        $this->model->update($id,$data);
    }
    public function delete_form($id){
        $this->model->delete($id);
    }


}
