<?php

require_once __DIR__ . '/../../helpers/Auth.php';

class Storage
{

    // folder
    public static function folder($name)
    {
        $path = __DIR__ . '/../../storage/' . $name . '/';

        if (!is_dir($path)) {
            // 0755 untuk akses folder linux (windows g kepakai)
            mkdir($path, 0755, true);
        }

        return $path;
    }

    public static function create($file, $folder)
    {
        if (empty($file['name'])) {
            return null;
        }

        $user_id = Auth::isLogin();

        // tipe file
        $tipe = pathinfo($file['name'], PATHINFO_EXTENSION);

        // nama file
        $filename = 'user_' . $user_id . '_post_' . time() . '.' . $tipe;

        $path = self::folder($folder) . $filename;

        if (!move_uploaded_file($file['tmp_name'], $path)) {
            return false;
        }

        // ini yang disimpan di database
        return 'storage/' . $folder . '/' . $filename;
    }

    public static function delete($path)
    {
        $fullPath = __DIR__ . '/../../' . $path;

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    public static function update($oldPath, $newFile, $folder)
    {

        if (empty($newFile['name'])) {
            return $oldPath;
        }

        // cek file baru
        $newPath = self::create($newFile, $folder);

        if ($newPath === false) {
            return false;
        }
        
        // hapus file lama
        self::delete($oldPath);

        return $newPath;
    }
}
