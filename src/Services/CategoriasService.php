<?php

namespace App\Services;

use config\Config;        // conexión a Postgres
use App\Models\Categoria; // modelo Categoria
use PDO;
use PDOException;

class CategoriasService
{
    // Se guarda la conexión PDO a la base de datos
    private PDO $db;

    // Constructor: obtiene y guarda la conexión PDO que nos da Config.
    public function __construct()
    {
        /*
         * Config::getInstance() devuelve la única instancia de Config (patrón Singleton).
         * Sobre esa instancia llamamos a getDb(), que nos devuelve el objeto PDO.
         * Guardamos ese PDO en $this->db para usarlo en los métodos del servicio.
         */
        $this->db = Config::getInstance()->getDb();
    }

    /*
     * findAll()
     * Devuelve todas las categorías que no están borradas (is_deleted = false).
     */
    public function findAll(): array
    {
        $sql = "SELECT id, nombre, created_at, updated_at, is_deleted
                FROM categorias
                WHERE is_deleted = FALSE
                ORDER BY nombre";

        // Preparamos la consulta (devuelve un PDOStatement)
        $stmt = $this->db->prepare($sql);

        // Ejecutamos la consulta (no hay parámetros en este caso)
        $stmt->execute();

        // Obtenemos todas las filas como array asociativo
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Convertimos cada fila en un objeto Categoria
        $categorias = [];

        foreach ($rows as $row) {
            $categorias[] = new Categoria(
                $row['id'],           // UUID
                $row['nombre'],
                $row['created_at'],
                $row['updated_at'],
                (bool)$row['is_deleted']
            );
        }

        return $categorias;
    }

    /*
     * findById()
     * Busca una categoría concreta por su id (UUID).
     * Devuelve un objeto Categoria o null si no existe.
     */
    public function findById(string $id): ?Categoria
    {
        $sql = "SELECT id, nombre, created_at, updated_at, is_deleted
                FROM categorias
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        // Pasamos el valor del marcador :id
        $stmt->execute([':id' => $id]);

        // Obtenemos una sola fila
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si no hay fila, devolvemos null
        if (!$row) {
            return null;
        }

        // Creamos el objeto Categoria a partir de la fila
        return new Categoria(
            $row['id'],
            $row['nombre'],
            $row['created_at'],
            $row['updated_at'],
            (bool)$row['is_deleted']
        );
    }

    /*
     * create()
     * Inserta una nueva categoría en la base de datos.
     * El id (UUID) viene generado desde el modelo Categoria.
     */
    public function create(Categoria $categoria): bool
    {
        $sql = "INSERT INTO categorias (id, nombre, created_at, updated_at, is_deleted)
                VALUES (:id, :nombre, NOW(), NOW(), :is_deleted)";

        $stmt = $this->db->prepare($sql);

        // Datos que se envían a la consulta
        $params = [
            ':id'         => $categoria->getId(),   // UUID generado en el modelo
            ':nombre'     => $categoria->nombre,    // gracias a __get()
            ':is_deleted' => $categoria->isDeleted, // gracias a __get()
        ];

        // execute() devuelve true/false según si se ha insertado bien o no
        return $stmt->execute($params);
    }

    /*
     * update()
     * Actualiza una categoría existente (nombre, is_deleted, updated_at).
     */
    public function update(Categoria $categoria): bool
    {
        $sql = "UPDATE categorias
                SET nombre = :nombre,
                    updated_at = NOW(),
                    is_deleted = :is_deleted
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $params = [
            ':id'         => $categoria->getId(),
            ':nombre'     => $categoria->nombre,
            ':is_deleted' => $categoria->isDeleted,
        ];

        $stmt->execute($params);

        // rowCount() nos dice cuántas filas se han modificado
        return $stmt->rowCount() === 1;
    }

    /*
     * softDelete()
     * Borrado lógico: marca la categoría como eliminada (is_deleted = true).
     */
    public function softDelete(string $id): bool
    {
        $sql = "UPDATE categorias
                SET is_deleted = TRUE,
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() === 1;
    }
}
