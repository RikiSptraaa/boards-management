<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use flight\Engine;

define('ROOT_PATH', dirname(__DIR__));

// ── Autoloader ────────────────────────────────────────────────────────────────
require ROOT_PATH . '/vendor/autoload.php';

// ── Environment ───────────────────────────────────────────────────────────────
$dotenv = Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();
$dotenv->required(['DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'JWT_SECRET']);

// ── Bootstrap ─────────────────────────────────────────────────────────────────
require ROOT_PATH . '/app/config/services.php';
require ROOT_PATH . '/app/config/routes.php';

// ── Run ───────────────────────────────────────────────────────────────────────
Flight::start();
