<?php

namespace App\Controllers;

use App\Models\Periodo;
use CodeIgniter\RESTful\ResourceController;

class Periodos extends ResourceController
{
    public function __construct()
    {
        $this->model = new Periodo();
    }

    public function index()
    {
        try {
            $periodo = $this->model->periodos();
            return $this->respuesta($periodo, '', 200);
        } catch (\Exception $e) {
            return $this->respuesta([], $e->getMessage(), 500);
        }
    }

    public function show($id = null)
    {
        try {
            if ($id == null) {
                return $this->respuesta([], 'No se ha especificado el Id', 400);
            }

            $periodo = $this->model->find($id);
            if ($periodo == null) {
                return $this->respuesta([], 'No se ha encontrado el periodo', 404);
            }

            return $this->respuesta($periodo, '', 200);
        } catch (\Exception $e) {
            return $this->respuesta([], $e->getMessage(), 500);
        }
    }

    public function create()
    {
        try {
            $periodo = $this->request->getJSON();
            $data = [
                'mes_ini' => $periodo->mes_ini,
                'mes_fin' => $periodo->mes_fin,
                'anio' => $periodo->anio,
                'status' => $periodo->status
            ];

            if ($this->model->insert($data)) {
                return $this->respuesta('Operacion Exitosa!', '', 200);
            } else {
                return $this->respuesta([], $this->model->validation->listErrors(), 400);
            }
        } catch (\Exception $e) {
            return $this->respuesta([], $e->getMessage(), 500);
        }
    }

    public function update($id = null)
    {
        try {
            if ($id == null) {
                return $this->respuesta([], 'No se ha pasado un Id valido', 400);
            }

            $periodoVerificada = $this->model->find($id);
            if ($periodoVerificada == null) {
                return $this->respuesta([], 'No se ha encontrado el periodo con el id: ' . $id, 404);
            }

            $periodo = $this->request->getJSON();
            $data = [
                'mes_ini' => $periodo->mes_ini,
                'mes_fin' => $periodo->mes_fin,
                'anio' => $periodo->anio,
                'status' => $periodo->status,
            ];

            if ($this->model->update($id, $data)) {
                return $this->respuesta('Operacion Actualizada', '', 200);
            } else {
                return $this->respuesta([], $this->model->validation->listErrors(), 400);
            }
        } catch (\Exception $e) {
            return $this->respuesta([], $e->getMessage(), 500);
        }
    }

    public function delete($id = null)
    {
        try {
            if ($id == null) {
                return $this->respuesta([], 'No se ha pasado un Id valido', 400);
            }

            $periodoVerificado = $this->model->find($id);
            if ($periodoVerificado == null) {
                return $this->respuesta([], 'No se ha encontrado el periodo con el id: ' . $id, 404);
            }

            if ($this->model->delete($id)) {
                return $this->respuesta('Se ha eliminado Correctamente!', '', 200);
            } else {
                return $this->respuesta([], 'No se ha podido eliminar el registro', 404);
            }
        } catch (\Exception $e) {
            return $this->respuesta([], $e->getMessage(), 500);
        }
    }

    private function respuesta($data, $mensaje, $codigo)
    {
        if ($codigo == 200) {
            return $this->respond([
                "status" => $codigo,
                "error" => false,
                "data" => $data
            ]);
        } else {
            return $this->respond([
                "status" => $codigo,
                "error" => true,
                "data" => $mensaje
            ]);
        }
    }
}