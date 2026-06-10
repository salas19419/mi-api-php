<?php
// Abre la etiqueta de PHP

namespace App\Controllers\Api;
// Define el espacio de nombres para organizar la clase en App\Controllers\Api

use CodeIgniter\RESTful\ResourceController;
// Importa la clase ResourceController del framework CodeIgniter

class UsuarioController extends ResourceController
// Define la clase UsuarioController que hereda de ResourceController
{
    // Abre el bloque de la clase
    
    protected $format = 'json';
    // Propiedad protegida que establece el formato de respuesta a JSON
    
     public function show($id = null)
    // Define la función pública show() que devuelve un usuario específico recibiendo su id como parámetro
    {
        // Abre el bloque de la función
        
        if (!$id) {
        // Verifica si la variable $id está vacía
        
            return $this->fail('ID de usuario requerido', 400);
            // Si no hay id, retorna un error con mensaje y código HTTP 400
            
        }
        // Cierra la condicional if

        $data = [
        // Crea un array asociativo $data que contendrá la respuesta del usuario
        
            'status' => 'success',
            // Define la clave 'status' con valor 'success'
            
            'message' => 'Usuario encontrado',
            // Define la clave 'message' con un mensaje de confirmación
            
            'data' => [
            // Define la clave 'data' que contiene la información del usuario
            
                'id' => $id,
                // Asigna el id del usuario que fue recibido como parámetro
                
                'nombre' => 'Usuario #' . $id,
                // Asigna el nombre del usuario concatenando el id
                
                'email' => 'usuario' . $id . '@email.com',
                // Asigna el email del usuario concatenando el id
                
                'rol' => 'cliente'
                // Asigna el rol del usuario como 'cliente'
                
            ]
            // Cierra el array con la información del usuario
            
        ];
        // Cierra el array $data

        return $this->respond($data, 200);
        // Retorna los datos con código HTTP 200 (éxito)
        
    }
    // Cierra la función show()

    public function index()
    // Define la función pública index() que devuelve la lista de usuarios
    {
        // Abre el bloque de la función
        
        $data = [
        // Crea un array asociativo $data que contendrá la respuesta
        
            'status' => 'success',
            // Define la clave 'status' con valor 'success'
            
            'message' => 'Lista de usuarios',
            // Define la clave 'message' con un mensaje descriptivo
            
            'data' => [
            // Define la clave 'data' que contiene un array con los usuarios
            
                [
                // Inicia el primer usuario (Juan Pérez)
                
                    'id' => 1,
                    // Asigna el id del usuario como 1
                    
                    'nombre' => 'Juan Pérez',
                    // Asigna el nombre del usuario
                    
                    'email' => 'juan@email.com',
                    // Asigna el correo electrónico del usuario
                    
                    'rol' => 'admin'
                    // Asigna el rol del usuario como 'admin'
                    
                ],
                // Cierra el primer usuario
                
                [
                // Inicia el segundo usuario (María García)
                
                    'id' => 2,
                    // Asigna el id del usuario como 2
                    
                    'nombre' => 'María García',
                    // Asigna el nombre del usuario
                    
                    'email' => 'maria@email.com',
                    // Asigna el correo electrónico del usuario
                    
                    'rol' => 'cliente'
                    // Asigna el rol del usuario como 'cliente'
                    
                ]
                // Cierra el segundo usuario
                
            ]
            // Cierra el array de usuarios
            
        ];
        // Cierra el array $data

        return $this->respond($data, 200);
        // Retorna los datos con código HTTP 200 (éxito)
        
    }
    // Cierra la función index()
    
   
}
// Cierra la clase UsuarioController