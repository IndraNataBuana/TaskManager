
<?php

class JsonResponse
{
    // Mengirim respons JSON
    public static function send(
        int $statusCode,
        array $payload
    ): void {

        http_response_code($statusCode);

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        try {

            $json = json_encode(
                $payload,
                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_UNICODE |
                JSON_THROW_ON_ERROR
            );

            echo $json;

        } catch (JsonException $e) {

            http_response_code(500);

            echo '{"success":false,"message":"Gagal membuat respons JSON."}';
        }

        exit;
    }

    // Respons berhasil
    public static function success(
        string $message,
        array $data = [],
        int $statusCode = 200
    ): void {

        self::send($statusCode, [
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    // Respons gagal
    public static function error(
        string $message,
        int $statusCode,
        array $errors = []
    ): void {

        $response = [
            'success' => false,
            'message' => $message
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        self::send($statusCode, $response);
    }
}
