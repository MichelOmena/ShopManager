<?php
// Responsible for credentials for the openAI API
// Uses a PHP config file (Config/secrets.php) instead of .env / Dotenv

function GetApiKey()
{
    $secretsFile = __DIR__ . '/secrets.php';

    if (file_exists($secretsFile)) {
        $secrets = require $secretsFile;
        if (isset($secrets['OPENAI_API_KEY'])) {
            return $secrets['OPENAI_API_KEY'];
        }
    }

    // Fallback: read from server-level environment variable
    return $_ENV['OPENAI_API_KEY'] ?? getenv('OPENAI_API_KEY') ?: null;
}


