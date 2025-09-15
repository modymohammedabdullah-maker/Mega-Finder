<?php
namespace MegaFinder;

use Dotenv\Dotenv;

class Bootstrap
{
    public static function init(): void
    {
        if (file_exists(__DIR__ . '/../.env')) {
            $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
            $dotenv->load();
        }
        // ensure storage directory exists
        $storage = $_ENV['STORAGE_PATH'] ?? 'storage/downloads';
        if (!is_dir($storage)) {
            mkdir($storage, 0755, true);
        }
    }
}