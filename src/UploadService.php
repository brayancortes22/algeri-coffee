<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';

/**
 * Valida y almacena imágenes de productos de forma segura.
 */
final class UploadService
{
    public static function saveProductImage(array $file): array
    {
        if (!isset($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Debes seleccionar una imagen válida.'];
        }

        $cfg = appConfig()['uploads'];
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $cfg['max_bytes']) {
            return ['ok' => false, 'error' => 'La imagen debe pesar máximo 2 MB.'];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return ['ok' => false, 'error' => 'Archivo de subida no válido.'];
        }

        if (@getimagesize($tmpPath) === false) {
            return ['ok' => false, 'error' => 'El archivo seleccionado no es una imagen válida.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
        if (!isset($cfg['allowed_mimes'][$mime])) {
            return ['ok' => false, 'error' => 'Solo se permiten imágenes JPG, PNG o WEBP.'];
        }

        $ext = $cfg['allowed_mimes'][$mime];
        $fileName = 'prod_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $relPath = $cfg['dir_relative'] . '/' . $fileName;
        $targetDir = appConfig()['root_path'] . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cfg['dir_relative']);

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $targetPath = $targetDir . DIRECTORY_SEPARATOR . $fileName;
        if (!move_uploaded_file($tmpPath, $targetPath)) {
            return ['ok' => false, 'error' => 'No se pudo guardar la imagen en el servidor.'];
        }

        return ['ok' => true, 'path' => $relPath];
    }
}
