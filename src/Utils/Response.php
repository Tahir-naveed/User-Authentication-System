<?php

namespace App\Utils;

class Response
{
    /**
     * Return JSON response
     */
    public static function json($data, $statusCode = 200)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    /**
     * Success response
     */
    public static function success($message = 'Success', $data = null, $statusCode = 200)
    {
        return self::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    /**
     * Error response
     */
    public static function error($message = 'Error', $data = null, $statusCode = 400)
    {
        return self::json([
            'success' => false,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    /**
     * Redirect to URL
     */
    public static function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Send file download
     */
    public static function download($filePath, $fileName)
    {
        if (!file_exists($filePath)) {
            self::error('File not found', null, 404);
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));

        readfile($filePath);
        exit;
    }
}

?>
