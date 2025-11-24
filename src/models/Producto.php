<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;

class Producto
{
    // Id numérico autoincremental (PRIMARY KEY en la BD)
    private ?int $id;

    // UUID único para identificar el producto de forma "externa"
    private string $uuid;

    // Datos principales del producto
    private ?string $marca;
    private ?string $modelo;
    private ?string $descripcion;
    private ?string $imagen;

    // Datos económicos y de stock
    private ?float $precio;
    private ?int $stock;

    // Relación con la categoría (FK: categorias.id, que es uuid)
    private ?string $categoriaId;

    // Fechas de creación y actualización
    private ?string $createdAt;
    private ?string $updatedAt;

    // Borrado lógico
    private bool $isDeleted;

    /**
     * Constructor de la clase Producto.
     *
     * - $id puede venir a null porque la BD lo genera sola.
     * - $uuid, si no viene, lo generamos con generateUUID().
     */
    public function __construct(
        ?int $id = null,
        ?string $uuid = null,
        ?string $marca = null,
        ?string $modelo = null,
        ?string $descripcion = null,
        ?string $imagen = null,
        ?float $precio = null,
        ?int $stock = null,
        ?string $categoriaId = null,
        ?string $createdAt = null,
        ?string $updatedAt = null,
        bool $isDeleted = false
    ) {
        $this->id          = $id;                             // bigint de la BD
        $this->uuid        = $uuid ?? $this->generateUUID();  // uuid (string)

        $this->marca       = $marca;
        $this->modelo      = $modelo;
        $this->descripcion = $descripcion;
        $this->imagen      = $imagen;
        $this->precio      = $precio;
        $this->stock       = $stock;
        $this->categoriaId = $categoriaId;
        $this->createdAt   = $createdAt;
        $this->updatedAt   = $updatedAt;
        $this->isDeleted   = $isDeleted;
    }

    /**
     * Devuelve el id numérico (PK) del producto.
     * Puede ser null si aún no se ha insertado en la BD.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Devuelve el UUID del producto.
     */
    public function getUuid(): string
    {
        return $this->uuid;
    }

    /**
     * Método mágico para leer propiedades privadas.
     * Permite usar $producto->marca, $producto->precio, etc.
     */
    public function __get(string $name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }

        throw new \Exception("La propiedad '$name' no existe en " . __CLASS__);
    }

    /**
     * Método mágico para escribir propiedades privadas.
     * Permite hacer $producto->stock = 10; por ejemplo.
     */
    public function __set(string $name, $value): void
    {
        if (property_exists($this, $name)) {
            $this->$name = $value;
            return;
        }

        throw new \Exception("La propiedad '$name' no existe en " . __CLASS__);
    }

    /**
     * Genera un identificador único (UUID v4) para el producto.
     * Esto se usará para el campo "uuid" de la tabla.
     */
    private function generateUUID(): string
    {
        return Uuid::uuid4()->toString();
    }
}
