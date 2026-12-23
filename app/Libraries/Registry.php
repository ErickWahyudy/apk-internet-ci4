<?php

namespace App\Libraries;

class Registry
{
    protected static $data = [];

    // Menyimpan data
    public static function set($key, $value)
    {
        static::$data[$key] = $value;
    }

    // Mengambil data berdasarkan kunci
    public static function get($key)
    {
        // Menggunakan isset untuk cek apakah kunci ada dalam array
        return isset(static::$data[$key]) ? static::$data[$key] : null;
    }

    // Memeriksa apakah kunci ada
    public static function has($key)
    {
        return isset(static::$data[$key]);
    }

    // Menghapus data berdasarkan kunci
    public static function remove($key)
    {
        if (static::has($key)) {
            unset(static::$data[$key]);
        }
    }

    // Mengambil semua data
    public static function all()
    {
        return static::$data;
    }
}
