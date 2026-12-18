<?php

class Session
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => !empty($_SERVER['HTTPS']),
            ]);
            session_start();
        }
    }

    public static function userId()
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['user_id'] = 1;
        }
        return $_SESSION['user_id'];
    }

    public static function flash($type, $message)
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function takeFlash()
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }

    public static function token()
    {
        if (empty($_SESSION['token'])) {
            $_SESSION['token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['token'];
    }

    public static function checkToken($token)
    {
        return is_string($token)
            && isset($_SESSION['token'])
            && hash_equals($_SESSION['token'], $token);
    }

    public static function filters(array $keys, $scope)
    {
        if (isset($_GET['reset'])) {
            unset($_SESSION['filters'][$scope]);
        }

        $given = array_filter(array_intersect_key($_GET, array_flip($keys)), 'is_string');
        if ($given) {
            $_SESSION['filters'][$scope] = $given;
            return $given;
        }

        return $_SESSION['filters'][$scope] ?? [];
    }
}
