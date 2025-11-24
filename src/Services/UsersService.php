<?php

namespace App\Services;

use config\Config;
use App\Models\User;
use PDO;

class UsersService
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
     * Devuelve todos los usuarios activos (is_deleted = false).
     *
     * @return User[]
     */
    public function findAll(): array
    {
        $sql = "SELECT id, nombre, apellidos, email, username, password,
                       created_at, updated_at, is_deleted
                FROM usuarios
                WHERE is_deleted = FALSE
                ORDER BY id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $users = [];

        foreach ($rows as $row) {
            $users[] = new User(
                (int)$row['id'],
                $row['nombre'],
                $row['apellidos'],
                $row['email'],
                $row['username'],
                $row['password'],
                $row['created_at'],
                $row['updated_at'],
                (bool)$row['is_deleted'],
                [] // roles se pueden cargar aparte
            );
        }

        return $users;
    }

    /**
     * Busca un usuario por su id.
     */
    public function findById(int $id): ?User
    {
        $sql = "SELECT id, nombre, apellidos, email, username, password,
                       created_at, updated_at, is_deleted
                FROM usuarios
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $user = new User(
            (int)$row['id'],
            $row['nombre'],
            $row['apellidos'],
            $row['email'],
            $row['username'],
            $row['password'],
            $row['created_at'],
            $row['updated_at'],
            (bool)$row['is_deleted'],
            []
        );

        $roles = $this->getRolesByUserId($user->getId());
        $user->setRoles($roles);

        return $user;
    }

    /**
     * Busca un usuario por su username (para login).
     * Devuelve un objeto User con sus roles o null si no existe.
     */
    public function findUserByUsername(string $username): ?User
    {
        $sql = "SELECT id, nombre, apellidos, email, username, password,
                       created_at, updated_at, is_deleted
                FROM usuarios
                WHERE username = :username
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':username' => $username]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $user = new User(
            (int)$row['id'],
            $row['nombre'],
            $row['apellidos'],
            $row['email'],
            $row['username'],
            $row['password'],
            $row['created_at'],
            $row['updated_at'],
            (bool)$row['is_deleted'],
            []
        );

        // Cargar roles desde user_roles
        $roles = $this->getRolesByUserId($user->getId());
        $user->setRoles($roles);

        return $user;
    }

    /**
     * Autentica a un usuario comprobando username y contraseña.
     *
     * @throws \Exception si el usuario no existe o la contraseña es incorrecta.
     */
    public function authenticate(string $username, string $password): User
    {
        // 1. Buscar el usuario por nombre de usuario
        $user = $this->findUserByUsername($username);

        // Si no existe, error de login
        if (!$user) {
            throw new \Exception('Usuario o contraseña incorrectos');
        }

        // 2. Verificar la contraseña enviada contra el hash guardado en BD
        if (!password_verify($password, $user->password)) {
            throw new \Exception('Usuario o contraseña incorrectos');
        }

        // 3. Todo correcto: devolvemos el objeto User (con roles)
        return $user;
    }

    /**
     * Devuelve los roles de un usuario como array de strings.
     */
    public function getRolesByUserId(int $userId): array
    {
        $sql = "SELECT roles
                FROM user_roles
                WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $roles = [];

        foreach ($rows as $row) {
            $roles[] = $row['roles'];
        }

        return $roles;
    }

    /**
     * Crea un nuevo usuario (encripta la contraseña antes de guardar).
     */
    public function create(User $user, string $plainPassword): bool
    {
        $passwordHash = password_hash($plainPassword, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios
                    (nombre, apellidos, email, username, password,
                     created_at, updated_at, is_deleted)
                VALUES
                    (:nombre, :apellidos, :email, :username, :password,
                     CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, :is_deleted)";

        $stmt = $this->db->prepare($sql);

        $params = [
            ':nombre'    => $user->nombre,
            ':apellidos' => $user->apellidos,
            ':email'     => $user->email,
            ':username'  => $user->username,
            ':password'  => $passwordHash,
            ':is_deleted'=> $user->isDeleted,
        ];

        $ok = $stmt->execute($params);

        if ($ok) {
            $lastId = $this->db->lastInsertId('usuarios_id_seq');
            if ($lastId !== false) {
                $user->id = (int)$lastId;
            }
        }

        return $ok;
    }

    /**
     * Actualiza los datos de un usuario (sin cambiar la contraseña).
     */
    public function update(User $user): bool
    {
        if ($user->getId() === null) {
            throw new \Exception('No se puede actualizar un usuario sin id');
        }

        $sql = "UPDATE usuarios
                SET nombre     = :nombre,
                    apellidos  = :apellidos,
                    email      = :email,
                    username   = :username,
                    updated_at = CURRENT_TIMESTAMP,
                    is_deleted = :is_deleted
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $params = [
            ':id'        => $user->getId(),
            ':nombre'    => $user->nombre,
            ':apellidos' => $user->apellidos,
            ':email'     => $user->email,
            ':username'  => $user->username,
            ':is_deleted'=> $user->isDeleted,
        ];

        $stmt->execute($params);

        return $stmt->rowCount() === 1;
    }

    /**
     * Borrado lógico: marca el usuario como eliminado (is_deleted = true).
     */
    public function softDelete(int $id): bool
    {
        $sql = "UPDATE usuarios
                SET is_deleted = TRUE,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() === 1;
    }
}
