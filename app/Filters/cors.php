<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Cors implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
       


        // Configurar headers CORS
        header('Access-Control-Allow-Origin: *','http://localhost:4200');
        header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method, Authorization");
         header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH');
        //header('Access-Control-Max-Age: 86400');
        //header('Content-Type: application/json');
        header("Access-Control-Allow-Credentials: true");


        // Manejar solicitud OPTIONS (preflight)
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method === 'OPTIONS') {
            header('HTTP/1.1 200 OK');
            exit();
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Agregar header adicional a la respuesta
        $response->setHeader('Access-Control-Allow-Origin', '*');
    }
}