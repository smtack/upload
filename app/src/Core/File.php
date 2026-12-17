<?php

namespace Core;

class File
{
    public static function get($file)
    {
        return (!empty($_FILES[$file]['name'])) ? $_FILES[$file]['name'] : false;
    }

    public static function getFileExtension($path)
    {
        return pathinfo($path, PATHINFO_EXTENSION);
    }

    public static function createUniqueFilename()
    {
        return "upload_" . time() . Hash::random(8);
    }

    public static function moveFile($file, $folder, $name)
    {
        if(move_uploaded_file($_FILES[$file]['tmp_name'], UPLOAD_ROOT . "/$folder/$name")) {
            return true;
        }

        return false;
    }

    public static function createVideoThumbnail(string $videoPath): string|false
    {
        $thumbnailFilename = self::createUniqueFilename() . ".jpg";
        $thumbnailPath = UPLOAD_ROOT . '/thumbnails/' . $thumbnailFilename;
        $input = escapeshellarg($videoPath);
        $output = escapeshellarg($thumbnailPath);
        $filter = escapeshellarg("scale=640:-1");

        $command = "ffmpeg -y -ss 5 -i " . $input
            . " -frames:v 1 -vf " . $filter
            . " -q:v 3 " . $output . " 2>&1";

        exec($command, $outputLines, $returnCode);
        clearstatcache(true, $thumbnailPath);

        if ($returnCode !== 0 || !is_file($thumbnailPath) || !filesize($thumbnailPath)) {
            $command = "ffmpeg -y -i " . $input
                . " -frames:v 1 -vf " . $filter
                . " -q:v 3 " . $output . " 2>&1";

            $outputLines = [];
            exec($command, $outputLines, $returnCode);
            clearstatcache(true, $thumbnailPath);
        }

        if ($returnCode !== 0 || !is_file($thumbnailPath) || !filesize($thumbnailPath)) {
            error_log("FFmpeg thumbnail generation failed: " . implode("\n", $outputLines));
            if (is_file($thumbnailPath)) {
                unlink($thumbnailPath);
            }

            return false;
        }

        return $thumbnailFilename;
    }

    public static function removeFile($path)
    {
        if(file_exists($path)) {
            unlink($path);

            return true;
        }
    }

    public static function downloadFile($path)
    {
        if(file_exists($path)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($path) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: '. filesize($path));

            flush();

            readfile($path);

            return true;
        }

        return false;
    }
}
