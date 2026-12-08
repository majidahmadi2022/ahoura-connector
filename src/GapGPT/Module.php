<?php
namespace Ahoura\Connector\GapGPT;
if (!defined('ABSPATH')) { exit; }
final class Module {
    public static function register($registry): void {
        if ($registry->hasProvider('gapgpt')) { return; }
        require_once __DIR__ . '/TextModel.php';
        require_once __DIR__ . '/ModelDirectory.php';
        require_once __DIR__ . '/Availability.php';
        require_once __DIR__ . '/Provider.php';
        $registry->registerProvider(Provider::class);
    }
}
