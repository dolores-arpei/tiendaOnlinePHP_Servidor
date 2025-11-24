<?php

namespace App\Services;

use config\Config;
use App\Models\Producto;
use PDO;

/**
 * Servicio para trabajar con la tabla "productos".
 */
class ProductosService
{
    private PDO $db;

    /**
     * Constructor: obtiene la conexión PDO desde la clase Config.
     */
    public function __construct()
    {
        $this->db = Config::getInstance()->getDb();
    }

    /**
     * Devuelve todos los productos activos (is_deleted = false).
     *
     * @return Producto[]
     */
    public function findAll(): array
    {
        $sql = "SELECT id, uuid, marca, modelo, descripcion, imagen,
                       precio, stock, categoria_id,
                       created_at, updated_at, is_deleted
                FROM productos
                WHERE is_deleted = FALSE
                ORDER BY id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $productos = [];

        foreach ($rows as $row) {
            $productos[] = new Producto(
                isset($row['id']) ? (int)$row['id'] : null,
                $row['uuid'],
                $row['marca'] ?? null,
                $row['modelo'] ?? null,
                $row['descripcion'] ?? null,
                $row['imagen'] ?? null,
                isset($row['precio']) ? (float)$row['precio'] : null,
                isset($row['stock']) ? (int)$row['stock'] : null,
                $row['categoria_id'] ?? null,
                $row['created_at'] ?? null,
                $row['updated_at'] ?? null,
                (bool)$row['is_deleted']
            );
        }

        return $productos;
    }

    /**
     * Busca productos por marca o modelo.
     * Si $q está vacío, devuelve todos (equivalente a findAll()).
     *
     * @return Producto[]
     */
    public function searchByMarcaOrModelo(string $q = ''): array
    {
        $q = trim($q);

        // Si el término está vacío, devolvemos todos los productos
        if ($q === '') {
            return $this->findAll();
        }

        $sql = "SELECT id, uuid, marca, modelo, descripcion, imagen,
                       precio, stock, categoria_id,
                       created_at, updated_at, is_deleted
                FROM productos
                WHERE is_deleted = FALSE
                  AND (marca ILIKE :q OR modelo ILIKE :q)
                ORDER BY id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':q' => "%{$q}%"]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $productos = [];

        foreach ($rows as $row) {
            $productos[] = new Producto(
                isset($row['id']) ? (int)$row['id'] : null,
                $row['uuid'],
                $row['marca'] ?? null,
                $row['modelo'] ?? null,
                $row['descripcion'] ?? null,
                $row['imagen'] ?? null,
                isset($row['precio']) ? (float)$row['precio'] : null,
                isset($row['stock']) ? (int)$row['stock'] : null,
                $row['categoria_id'] ?? null,
                $row['created_at'] ?? null,
                $row['updated_at'] ?? null,
                (bool)$row['is_deleted']
            );
        }

        return $productos;
    }

    /**
     * Busca un producto por su id numérico (PRIMARY KEY).
     *
     * @return Producto|null
     */
    public function findById(int $id): ?Producto
    {
        $sql = "SELECT id, uuid, marca, modelo, descripcion, imagen,
                       precio, stock, categoria_id,
                       created_at, updated_at, is_deleted
                FROM productos
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Producto(
            isset($row['id']) ? (int)$row['id'] : null,
            $row['uuid'],
            $row['marca'] ?? null,
            $row['modelo'] ?? null,
            $row['descripcion'] ?? null,
            $row['imagen'] ?? null,
            isset($row['precio']) ? (float)$row['precio'] : null,
            isset($row['stock']) ? (int)$row['stock'] : null,
            $row['categoria_id'] ?? null,
            $row['created_at'] ?? null,
            $row['updated_at'] ?? null,
            (bool)$row['is_deleted']
        );
    }

    /**
     * Inserta un nuevo producto en la base de datos.
     */
    public function create(Producto $producto): bool
    {
        $sql = "INSERT INTO productos
                    (uuid, marca, modelo, descripcion, imagen,
                     precio, stock, categoria_id,
                     created_at, updated_at, is_deleted)
                VALUES
                    (:uuid, :marca, :modelo, :descripcion, :imagen,
                     :precio, :stock, :categoria_id,
                     CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, :is_deleted)";

        $stmt = $this->db->prepare($sql);

        $params = [
            ':uuid'        => $producto->getUuid(),
            ':marca'       => $producto->marca,
            ':modelo'      => $producto->modelo,
            ':descripcion' => $producto->descripcion,
            ':imagen'      => $producto->imagen ?? 'https://via.placeholder.com/150',
            ':precio'      => $producto->precio,
            ':stock'       => $producto->stock,
            ':categoria_id'=> $producto->categoriaId,
            ':is_deleted'  => $producto->isDeleted,
        ];

        $ok = $stmt->execute($params);

        if ($ok) {
            $lastId = $this->db->lastInsertId('productos_id_seq');
            if ($lastId !== false) {
                $producto->id = (int)$lastId; // gracias a __set()
            }
        }

        return $ok;
    }

    /**
     * Actualiza un producto existente (por id numérico).
     */
    public function update(Producto $producto): bool
{
    $sql = "UPDATE productos
            SET marca       = :marca,
                modelo      = :modelo,
                precio      = :precio,
                stock       = :stock,
                categoria_id= :categoria_id,
                is_deleted  = :is_deleted,
                updated_at  = CURRENT_TIMESTAMP
            WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    // Enlazamos cada parámetro con su tipo
    $stmt->bindValue(':id',           $producto->getId(),          \PDO::PARAM_INT);
    $stmt->bindValue(':marca',        $producto->marca,            \PDO::PARAM_STR);
    $stmt->bindValue(':modelo',       $producto->modelo,           \PDO::PARAM_STR);
    $stmt->bindValue(':precio',       $producto->precio,          \PDO::PARAM_STR); // o PARAM_STR y que Postgres convierta
    $stmt->bindValue(':stock',        $producto->stock,            \PDO::PARAM_INT);
    $stmt->bindValue(':categoria_id', $producto->categoriaId,      \PDO::PARAM_INT);

    // Aquí lo importante: lo marcamos explícitamente como boolean
    $stmt->bindValue(':is_deleted',   (bool)$producto->isDeleted,  \PDO::PARAM_BOOL);

    $stmt->execute();

    // Opcional: comprobar que se ha tocado 1 fila
    return $stmt->rowCount() === 1;
}


    /**
 * Borrado físico de un producto:
 * elimina la fila de la tabla productos.
 *
 * Solo debería llamarse desde delete.php, que ya comprueba
 * que el usuario tiene rol de administrador.
 */
public function delete(int $id): bool
{
    $sql = "DELETE FROM productos
            WHERE id = :id";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);

    return $stmt->rowCount() === 1;
}

}
