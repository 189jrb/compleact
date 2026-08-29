<?php

namespace App\Controllers;

use App\Models\JefeDepartamento;
use CodeIgniter\RESTful\ResourceController;

class JefesDepartamento extends ResourceController
{
    public function __construct()
    {
        $this->model = new JefeDepartamento();
    }

    public function index()
    {
        try {
            $jefes = $this->model->jefeDepartamento();
            return $this->respuesta($jefes, '', 200);
        } catch (\Exception $e) {
            return $this->respuesta([], $e->getMessage(), 500);
        }
    }

    public function show($rfc = null)
    {
        try {
            if ($rfc == null) {
                return $this->respuesta([], 'No se ha especificado el RFC', 400);
            }

            $jefe = $this->model->find($rfc);
            if ($jefe == null) {
                return $this->respuesta([], 'No se ha encontrado el RFC', 404);
            }

            return $this->respuesta($jefe, '', 200);
        } catch (\Exception $e) {
            return $this->respuesta([], $e->getMessage(), 500);
        }
    }

    public function create()
    {
        try {
            $json = $this->request->getJSON();

            // Verificar que se recibió JSON
            if (empty($json) || !is_object($json)) {
                return $this->respuesta([], 'No se recibió JSON válido. Asegúrate de enviar Content-Type: application/json', 400);
            }

            // Validar campos requeridos
            $requiredFields = ['rfc', 'nombre', 'apellidos', 'clave', 'departamento'];
            $missingFields = [];

            foreach ($requiredFields as $field) {
                if (!isset($json->$field) || empty($json->$field)) {
                    $missingFields[] = $field;
                }
            }

            if (!empty($missingFields)) {
                return $this->respuesta([], 'Faltan campos requeridos: ' . implode(', ', $missingFields), 400);
            }

            $data = [
                'rfc' => $json->rfc,
                'nombre' => $json->nombre,
                'apellidos' => $json->apellidos,
                'clave' => $json->clave,
                'fecha_ingreso' => $json->fecha_ingreso ?? null,
                'fecha_termina' => $json->fecha_termina ?? $json->fecha_ingreso ?? null,
                'status' => $json->status ?? 'activo',
                'departamento' => $json->departamento,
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

    public function update($rfc = null)
    {
        try {
            if ($rfc == null) {
                return $this->respuesta([], 'No se ha pasado un RFC valido', 400);
            }

            $jefeVerificado = $this->model->find($rfc);
            if ($jefeVerificado == null) {
                return $this->respuesta([], 'No se ha encontrado un Jefe con el rfc: ' . $rfc, 404);
            }

            $json = $this->request->getJSON();

            // Verificar que se recibió JSON
            if (empty($json) || !is_object($json)) {
                return $this->respuesta([], 'No se recibió JSON válido. Asegúrate de enviar Content-Type: application/json', 400);
            }

            $data = [
                'nombre' => $json->nombre ?? null,
                'apellidos' => $json->apellidos ?? null,
                'clave' => $json->clave ?? null,
                'fecha_ingreso' => $json->fecha_ingreso ?? null,
                'fecha_termina' => $json->fecha_termina ?? $json->fecha_ingreso ?? null,
                'status' => $json->status ?? null,
                'departamento' => $json->departamento ?? null,
            ];

            if ($this->model->update($rfc, $data)) {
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
                return $this->respuesta([], 'No se ha pasado un RFC valido', 400);
            }

            $jefedepaVerificado = $this->model->find($id);
            if ($jefedepaVerificado == null) {
                return $this->respuesta([], 'No se ha encontrado el departamento con el RFC: ' . $id, 404);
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

    public function ValidaJfdpto($rfc = null)
    {
        try {
            if ($rfc == null) {
                return $this->respuesta([], 'No se ha especificado el RFC del Jefe Departamento.', 400);
            }

            $jdpto = $this->model->ValidaRFC($rfc);
            if ($jdpto == false) {
                return $this->respuesta([], 'No se ha encontrado el Jefe Departamento.', 404);
            }

            return $this->respuesta($jdpto, '', 200);
        } catch (\Exception $e) {
            return $this->respuesta([], $e->getMessage(), 500);
        }
    }

    public function login()
    {
        try {
            $credenciales = $this->request->getJSON();

            // Verificar que se recibió JSON
            if (empty($credenciales) || !is_object($credenciales)) {
                return $this->respuesta([], 'No se recibió JSON válido. Asegúrate de enviar Content-Type: application/json', 400);
            }

            if (empty($credenciales->rfc) || empty($credenciales->clave)) {
                return $this->respuesta([], 'El rfc y la clave son requeridos', 400);
            }

            $rfc = $credenciales->rfc;
            $clave = $credenciales->clave;

            $jdpto = $this->model->Acceso($rfc, $clave);
            if ($jdpto == false) {
                return $this->respuesta([], 'Datos erroneos.', 404);
            }

            return $this->show($rfc);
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
