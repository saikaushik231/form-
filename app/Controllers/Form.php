<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use APP\Models\Form as FormModel;
class Form extends ResourceController
{
    protected$modelName   ;
    public function __construct()
    {
        $this->modelName= new FormModel()   ;
        helper('form');
    }   
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $this->model->get_data();
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $request=service('request');
        $data=$request->getJSON(true);
        $create=$this->model->create_form($data);
        return $this->response->setJSON(['data'=>$data])->setStatusCode(200);
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $request=service('request');
         $data=$request->getJSON(true);
        $update=$this->model->update_form($id,$data);
         return $this->response->setJSON(['updated_data'=>$data])->setStatusCode(200);

    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $this->model->detele($id);
    }
}
