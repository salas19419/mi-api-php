<?php
// Abre la etiqueta de PHP para indicar que el código está escrito en PHP

namespace App\Controllers\Api;
// Define el espacio de nombres para organizar la clase en la carpeta App\Controllers\Api

use CodeIgniter\RESTful\ResourceController;
// Importa la clase ResourceController del framework CodeIgniter para heredar sus funcionalidades

class ProductoController extends ResourceController
// Define la clase ProductoController que hereda de ResourceController para crear un controlador RESTful
{
    // Abre el bloque de la clase con una llave
    
    // Forzar respuestas en JSON
    protected $format = 'json';
    // Propiedad protegida que establece el formato de respuesta a JSON en lugar de XML

    /**
     * GET /api/productos
     * Devuelve lista de productos
     */
    // Comentario de documentación que explica que este método responde a GET /api/productos
       public function index()
    {
        // 1. Llamamos al modelo
        $productoModel = new \App\Models\ProductoModel();
        
        // 2. El modelo busca todos los registros en la BD
        $data = $productoModel->findAll();

        // 3. Respondemos con los datos reales
        return $this->respond([
            'status'  => 'success',
            'message' => 'Lista de productos desde MySQL',
            'data'    => $data
        ], 200);
    }

    /**
     * GET /api/productos/{id}
     * Devuelve un producto específico
     */
    // Comentario de documentación que explica que este método responde a GET /api/productos/{id}
    public function show($id = null)
    // Define la función pública show() que recibe un parámetro id opcional (puede ser null)
    {
        // Abre el bloque de la función
        
        if (!$id) {
        // Verifica si la variable $id está vacía (no contiene un valor)
        
            return $this->fail('ID de producto requerido', 400);
            // Si no hay id, retorna un error con mensaje y código HTTP 400 (solicitud incorrecta)
            
        }
        // Cierra la condicional if

        $data = [
        // Crea un array asociativo llamado $data que contendrá la respuesta con el producto encontrado
        
            'status'  => 'success',
            // Define la clave 'status' con valor 'success' para indicar que se encontró el producto
            
            'message' => 'Producto encontrado',
            // Define la clave 'message' con un mensaje indicando que la búsqueda fue exitosa
            
            'data'    => [
            // Define la clave 'data' que contendrá la información del producto
            
                'id'       => $id,
                // Asigna el id del producto que fue recibido como parámetro
                
                'nombre'   => 'Producto #' . $id,
                // Asigna el nombre del producto concatenando la variable $id al final
                
                'precio'   => 9.99,
                // Asigna un precio fijo de 9.99 al producto
                
                'categoria'=> 'General'
                // Asigna la categoría del producto como 'General'
                
            ]
            // Cierra el array con los datos del producto
            
        ];
        // Cierra el array $data

        return $this->respond($data, 200);
        // Retorna los datos con el método respond() usando el código HTTP 200 (éxito)
        
    }
    // Cierra la función show()

    public function store()
    // Define la función pública store() que recibe y guarda un nuevo producto
    {
        // Abre el bloque de la función
        
        // 1. Obtenemos el modelo
        $model = new \App\Models\ProductoModel();
        // Crea una nueva instancia del modelo ProductoModel para interactuar con la BD
        
        // 2. Obtenemos los datos enviados (JSON o Formulario)
        $data = $this->request->getPost();
        // Obtiene los datos enviados por POST desde un formulario
        
        // Si viene como JSON (común en Vue.js)
        if (empty($data)) {
        // Verifica si $data está vacía (no vino datos por POST)
        
            $data = $this->request->getJson();
            // Si no hay datos POST, intenta obtenerlos en formato JSON del cuerpo de la solicitud
            
        }
        // Cierra la condicional if

        // 3. Intentamos guardar
        // 4. El modelo se encargará de validar ($allowedFields) automáticamente
        if ($model->insert($data)) {
        // Intenta insertar los datos en la BD usando el método insert del modelo
        
            return $this->respondCreated([
            // Si la inserción fue exitosa, retorna un array con respuesta
            
                'message' => 'Producto guardado exitosamente',
                // Mensaje de confirmación
                
                'id'      => $model->getInsertID()
                // Obtiene el ID del producto que acaba de ser insertado
                
            ]);
            // Cierra el respondCreated
            
        }
        // Cierra la condicional if

        // 4. Si hay error de validación
        return $this->fail($model->errors(), 400);
        // Retorna los errores del modelo con código HTTP 400 (solicitud incorrecta)
        
    }
    // Cierra la función store()
    
    public function update($id = null)
    // Define la función pública update() que actualiza un producto existente recibiendo su id
    {
        // Abre el bloque de la función
        
        // 1. Validar que existe el ID
        if (!$id) {
        // Verifica si el parámetro $id está vacío
        
            return $this->fail('ID de producto requerido', 400);
            // Si no hay id, retorna un error con código HTTP 400
            
        }
        // Cierra la condicional if

        // 2. Obtener el modelo
        $model = new \App\Models\ProductoModel();
        // Crea una nueva instancia del modelo ProductoModel

        // 3. Verificar que el producto existe
        $producto = $model->find($id);
        // Busca el producto en la BD usando su id
        
        if (!$producto) {
        // Verifica si el producto fue encontrado
        
            return $this->failNotFound('Producto no encontrado');
            // Si no existe el producto, retorna un error 404 (no encontrado)
            
        }
        // Cierra la condicional if

        // 4. Obtener los datos enviados
        $data = $this->request->getPost();
        // Obtiene los datos enviados por POST desde un formulario
        
        if (empty($data)) {
        // Verifica si $data está vacía
        
            $data = $this->request->getJson();
            // Si no hay datos POST, intenta obtenerlos en formato JSON
            
        }
        // Cierra la condicional if

        // 5. Actualizar (solo los campos permitidos)
        if ($model->update($id, $data)) {
        // Intenta actualizar el producto en la BD con los nuevos datos
        
            return $this->respond([
            // Si la actualización fue exitosa, retorna un array con respuesta
            
                'message' => 'Producto actualizado exitosamente',
                // Mensaje de confirmación
                
                'id'      => $id
                // Retorna el id del producto actualizado
                
            ]);
            // Cierra el respond
            
        }
        // Cierra la condicional if

        // 6. Si hay error de validación
        return $this->fail($model->errors(), 400);
        // Retorna los errores del modelo con código HTTP 400
        
    }
    // Cierra la función update()
    
    public function delete($id = null)
    // Define la función pública delete() que elimina un producto existente recibiendo su id
    {
        // Abre el bloque de la función
        
        // 1. Validar que existe el ID
        if (!$id) {
        // Verifica si el parámetro $id está vacío
        
            return $this->fail('ID de producto requerido', 400);
            // Si no hay id, retorna un error con código HTTP 400
            
        }
        // Cierra la condicional if

        $model = new \App\Models\ProductoModel();
        // Crea una nueva instancia del modelo ProductoModel

        // 2. Verificar que el producto existe antes de intentar borrarlo
        $producto = $model->find($id);
        // Busca el producto en la BD usando su id
        
        if (!$producto) {
        // Verifica si el producto fue encontrado
        
            return $this->failNotFound('Producto no encontrado');
            // Si no existe el producto, retorna un error 404 (no encontrado)
            
        }
        // Cierra la condicional if

        // 3. Borrar el registro
        if ($model->delete($id)) {
        // Intenta eliminar el producto de la BD
        
            return $this->respondDeleted([
            // Si la eliminación fue exitosa, retorna un array con respuesta
            
                'message' => 'Producto eliminado correctamente',
                // Mensaje de confirmación
                
                'id'      => $id
                // Retorna el id del producto eliminado
                
            ]);
            // Cierra el respondDeleted
            
        }
        // Cierra la condicional if

        return $this->fail('Error al eliminar el producto', 500);
        // Si hay un error en la eliminación, retorna un error con código HTTP 500
        
    }
    // Cierra la función delete()

}
// Cierra la clase ProductoController