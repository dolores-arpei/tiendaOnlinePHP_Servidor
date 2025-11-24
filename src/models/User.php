<?php

namespace App\Models;

/**
 * Clase modelo que representa una fila de la tabla "usuarios".
 */
class User
{
    // Id numérico autoincremental (PRIMARY KEY en la BD)
    private ?int $id;

    // Datos personales y de acceso
    private ?string $nombre;
    private ?string $apellidos;
    private ?string $email;
    private ?string $username;
    private ?string $password; // hash de la contraseña

    // Fechas de creación y actualización
    private ?string $createdAt;
    private ?string $updatedAt;

    // Borrado lógico
    private bool $isDeleted;

    // Roles del usuario (vienen de la tabla user_roles)
    private array $roles;

    /**
     * Constructor de la clase User.
     */
    public function __construct(
        ?int $id = null,
        ?string $nombre = null,
        ?string $apellidos = null,
        ?string $email = null,
        ?string $username = null,
        ?string $password = null,
        ?string $createdAt = null,
        ?string $updatedAt = null,
        bool $isDeleted = false,
        array $roles = []
    ) {
        $this->id        = $id;
        $this->nombre    = $nombre;
        $this->apellidos = $apellidos;
        $this->email     = $email;
        $this->username  = $username;
        $this->password  = $password;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->isDeleted = $isDeleted;
        $this->roles     = $roles;
    }

    /**
     * Devuelve el identificador del usuario.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Método mágico para leer propiedades privadas.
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
     * Establece todos los roles del usuario.
     */
    public function setRoles(array $roles): void
    {
        $this->roles = $roles;
    }

    /**
     * Añade un rol al usuario si no lo tiene ya.
     */
    public function addRole(string $role): void
    {
        if (!in_array($role, $this->roles, true)) {
            $this->roles[] = $role;
        }
    }
}
