<?php
class CookieController
{

    public function setUserPreference($key, $value)
    {
        
        setcookie($key, $value, [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
    }

    public function getUserPreference($key)
    {
        return $_COOKIE[$key] ?? null;
    }

    public function deleteUserPreference($key)
    {
        setcookie($key, '', time() - 3600, '/');
    }
}
