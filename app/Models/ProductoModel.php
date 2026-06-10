<?php
// Abre la etiqueta de PHP

namespace App\Models;
// Define el espacio de nombres para organizar la clase en App\Models

use CodeIgniter\Model;
// Importa la clase Model del framework CodeIgniter

class ProductoModel extends Model
// Define la clase ProductoModel que hereda de Model
{
    // Abre el bloque de la clase
    
    protected $table            = 'productos';
    // Propiedad protegida que especifica el nombre de la tabla en la base de datos
    
    protected $primaryKey       = 'id';
    // Propiedad protegida que define la columna que actúa como clave primaria
    
    protected $useAutoIncrement = true;
    // Propiedad protegida que permite autoincremento automático en la clave primaria
    
    protected $returnType       = 'array';
    // Propiedad protegida que especifica que los resultados se devuelven como arrays
    
    protected $useSoftDeletes   = false;
    // Propiedad protegida que desactiva el borrado lógico (soft delete)
    
    protected $protectFields    = true;
    // Propiedad protegida que activa la protección de campos contra inyección de datos
    
    //  IMPORTANTE: Solo estos campos se pueden insertar/actualizar
    protected $allowedFields    = ['nombre', 'precio', 'categoria','descripcion'];
    // Propiedad protegida que define qué campos pueden ser insertados o actualizados en la BD

    // Fechas automáticas (created_at y updated_at)
    protected $useTimestamps = true;
    // Propiedad protegida que activa los campos de fecha automáticos
    
    protected $createdField  = 'created_at';
    // Propiedad protegida que especifica el nombre del campo para la fecha de creación
    
    protected $updatedField  = 'updated_at';
    // Propiedad protegida que especifica el nombre del campo para la fecha de actualización

    // Validaciones básicas
    protected $validationRules = [
    // Propiedad protegida que define las reglas de validación para cada campo
    
        'nombre'    => 'required|min_length[3]|max_length[100]',
        // Define que 'nombre' es obligatorio, mínimo 3 caracteres y máximo 100
        
        'precio'    => 'required|numeric',
        // Define que 'precio' es obligatorio y debe ser un valor numérico
        
        'categoria' => 'required|min_length[3]'
        // Define que 'categoria' es obligatoria y debe tener mínimo 3 caracteres

        
        
    ];
    // Cierra el array de reglas de validación
    
}
// Cierra la clase ProductoModel