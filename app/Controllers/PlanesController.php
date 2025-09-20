<?php

namespace App\Controllers;

class PlanesController extends BaseController
{
    public function verPlanes(){
        //utilizar servidor HTTP
        $cliente=\Config\Services::curlrequest();
        $respuesta = $cliente->get('https://ejemploproyectos2024.x10.mx/ci4_telefonia/public/api/planes');
        $datos = json_decode($respuesta->getBody(),true);
        //print_r($datos);
        return view('planes',['datos'=>$datos]);
    }
    public function nuevo(){
        return view('planes_nuevos');
    }
    public function agregar(){
        //utilizar servidor HTTP
        $cliente=\Config\Services::curlrequest();
        $datos=[
            'nombre'=>$this->request->getvar('txtNombre'),
            'pago_mensual'=>$this->request->getvar('txtPagoMensual'),
            'cantidad_minutos'=>$this->request->getvar('txtCantidadMinutos'),
            'cantidad_mensajes'=>$this->request->getvar('txtCantidadMensajes')
        ];
        //print_r($datos);
        $respuesta = $cliente->request(
            'POST',
            'https://ejemploproyectos2024.x10.mx/ci4_telefonia/public/api/planes',
            [
                'headers'=>[
                    'Content-Type'=>'application/json',
                    'Accept'=>'application/json'
                ],
                'json'=>$datos
            ]);
            echo "Datos almacenados";
    }
}