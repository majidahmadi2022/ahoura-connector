<?php
/**
 * Plugin Name: Ahoura Connector
 * Plugin URI: https://ahoura-group.ir/
 * Description: Native AI connectors for WordPress, starting with GapGPT.
 * Version: 1.4.0
 * Requires at least: 7.0
 * Requires PHP: 7.4
 * Author: Majid Ahmadi
 * Author URI: https://ahoura-group.ir/
 * License: Proprietary (see LICENSE.txt)
 * Text Domain: ahoura-connector
 */
namespace Ahoura\Connector;
if (!defined('ABSPATH')) { exit; }
const VERSION = '1.4.0';
require_once __DIR__ . '/src/Plugin.php';
Plugin::boot();
