<?php

class Auth{
    // cek login
    public static function isLogin()
    {
        session_start();

        if (!isset($_SESSION['user_id'])) {
            return false;
        }

        return $_SESSION['user_id'];
    }
}
