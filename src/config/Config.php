<?php

namespace config;

use Dotenv\Dotenv;
use PDO;
use PDOException;

class Config
{
    // instancia única (singleton)
    private static ?Config $instance = null;

    // datos de conexión
    private string $postgresDb;
    private string $postgresUser;
    private string $postgresPassword;
    private string $postgresHost;
    private int    $postgresPort;

    // conexión PDO
    private ?PDO $db = null;

    // rutas
    // raíz del proyecto dentro del contenedor
    private string $rootPath   = '/var/www/html/';               // aquí está el .env
    private string $uploadPath = '/var/www/html/src/uploads/';   // carpeta física
    private string $uploadUrl  = 'http://localhost:8080/uploads/'; // URL pública

    /**
     * Constructor privado: carga .env y variables de conexión
     */
    private function __construct()
    {
        // 1. cargar .env desde la raíz del proyecto
        $dotenv = Dotenv::createImmutable($this->rootPath);
        $dotenv->load();

        // 2. leer variables de entorno
        $this->postgresDb       = $_ENV['POSTGRES_DB']       ?? 'tienda';
        $this->postgresUser     = $_ENV['POSTGRES_USER']     ?? 'admin';
        $this->postgresPassword = $_ENV['POSTGRES_PASSWORD'] ?? 'admin';
        $this->postgresHost     = $_ENV['DATABASE_HOST']     ?? 'postgres-db';
        $this->postgresPort     = (int)($_ENV['POSTGRES_PORT'] ?? 5432);
    }

    /**
     * Devuelve la instancia única de Config (patrón Singleton)
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Devuelve el objeto PDO de conexión a la base de datos
     */
    public function getDb(): PDO
    {
        if ($this->db === null) {
            $this->connect();
        }
        return $this->db;
    }

    /**
     * Realiza la conexión a PostgreSQL usando PDO
     */
    private function connect(): void
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s',
            $this->postgresHost,
            $this->postgresPort,
            $this->postgresDb
        );

        try {
            $this->db = new PDO($dsn, $this->postgresUser, $this->postgresPassword, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }

    /**
     * NUEVO: devuelve la ruta física donde se guardan los archivos subidos
     */
    public function getUploadPath(): string
    {
        return $this->uploadPath;
    }

    /**
     * NUEVO: devuelve la URL base pública de la carpeta uploads
     * (ej: http://localhost:8080/uploads/)
     */
    public function getUploadUrl(): string
    {
        return $this->uploadUrl;
    }
}
