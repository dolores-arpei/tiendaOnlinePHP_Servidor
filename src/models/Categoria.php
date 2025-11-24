<?php

namespace App\Models; // para que Composer pueda autoloadear la clase.

use Ramsey\Uuid\Uuid; // se importa la clase que genera UUID

// Clase modelo que representa una fila de la tabla "categorias"
class Categoria
{
    // Identificador único (columna "id" en la BD)
    private string $id;

    // Nombre de la categoría (columna "nombre")
    private ?string $nombre;

    // Fechas de creación y actualización (columnas "created_at" y "updated_at")
    private ?string $createdAt;
    private ?string $updatedAt;

    // Borrado lógico (columna "is_deleted": true = borrada, false = activa)
    private bool $isDeleted;
    
    /*
     * Constructor de la clase Categoria.
     * Permite inicializar todos los campos con valores opcionales.
     * Si no se pasa $id, se genera automáticamente un UUID.
     */
    public function __construct(
        ?string $id = null,          // puede ser string o null
        ?string $nombre = null,
        ?string $createdAt = null,
        ?string $updatedAt = null,
        bool $isDeleted = false
    ) {
        // Si no se pasa id, generamos uno nuevo con UUID
        $this->id        = $id ?? $this->generateUUID();
        $this->nombre    = $nombre;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->isDeleted = $isDeleted;
    }

    // Devuelve el identificador de la categoría (UUID)
    public function getId(): string
    {
        return $this->id;
    }

    /*
     * Método mágico para leer propiedades privadas.
     * Permite usar $categoria->nombre, $categoria->isDeleted, etc.
     */
    public function __get(string $name)
    {
        // Si la propiedad existe dentro de la clase...
        if (property_exists($this, $name)) {
            return $this->$name;   // ✅ CORREGIDO: usamos $name, no "name"
        }

        // Si la propiedad no existe, lanzamos un error
        throw new \Exception("La propiedad '$name' no existe en " . __CLASS__);
    }

    /*
     * Método mágico para escribir propiedades privadas.
     * Se ejecuta cuando hacemos, por ejemplo:
     * $categoria->nombre = 'GUITARRAS';
     */
    public function __set(string $name, $value): void
    {
        if (property_exists($this, $name)) {
            $this->$name = $value;
            return;
        }

        throw new \Exception("La propiedad '$name' no existe en " . __CLASS__);
    }

    /*
     * Genera un identificador único (UUID v4) para la categoría.
     * Se usará para el campo "id" de la tabla.
     */
    private function generateUUID(): string
    {
        // Uuid::uuid4() crea un UUID aleatorio, toString() lo pasa a texto
        return Uuid::uuid4()->toString();
    }
}
