<?php
declare(strict_types=1);

class Csrf
{
    public static function verify(): void
    {
        $submitted = $_POST['csrf_token'] ?? '';
        $known = $_SESSION['csrf_token'] ?? '';
        if (!is_string($submitted) || !is_string($known) || !hash_equals($known, $submitted)) {
            http_response_code(403);
            exit('Request could not be verified. Go back and try again.');
        }
    }
}
