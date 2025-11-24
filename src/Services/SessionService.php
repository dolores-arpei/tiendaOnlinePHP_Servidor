<?php

namespace App\Services;

class SessionService
{
    // Para asegurarnos de que solo llamamos a session_start() una vez
    private static $started = false;

    /**
     * Inicia la sesión (si no está iniciada).
     */
    public static function start(): void
    {
        if (!self::$started) {
            session_start();
            self::$started = true;
        }
    }

    /**
     * Guarda los datos del usuario logueado en la sesión.
     */
    public static function setUser(array $user): void
    {
        $_SESSION['usuario'] = $user;
    }

    /**
     * Devuelve el usuario actual o null si no hay.
     */
    public static function getUser(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    /**
     * ¿Hay alguien logueado?
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['usuario']);
    }

    /**
     * ¿El usuario actual es administrador?
     */
    public static function isAdmin(): bool
    {
        return isset($_SESSION['usuario']['rol'])
            && $_SESSION['usuario']['rol'] === 'admin';
    }

    /**
     * Cierra la sesión y borra los datos del usuario.
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (session_id() !== '' || isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        session_destroy();
        self::$started = false;
    }

    /**
     * Guarda un mensaje "flash" en la sesión (para mostrar una vez).
     */
    public static function setFlash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    /**
     * Devuelve el mensaje flash y lo elimina para que no se repita.
     */
    public static function getFlash(): ?string
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }

        $message = $_SESSION['flash'];
        unset($_SESSION['flash']);

        return $message;
    }
}
