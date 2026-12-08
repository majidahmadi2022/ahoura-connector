<?php
namespace Ahoura\Connector;
use WordPress\AiClient\AiClient;
if (!defined('ABSPATH')) { exit; }
final class Plugin {
    private static $error = false;
    public static function boot(): void {
        add_action('init', [self::class, 'register'], 5);
        require_once __DIR__ . '/GapGPT/Billing.php';
        require_once __DIR__ . '/Writer/Editor.php';
        Writer\Editor::boot();
        add_action('admin_menu', [self::class, 'menu']);
        add_action('admin_notices', [self::class, 'notice']);
    }
    public static function register(): void {
        if (!class_exists(AiClient::class) || !class_exists('WordPress\\AiClient\\Providers\\OpenAiCompatibleImplementation\\AbstractOpenAiCompatibleTextGenerationModel') || !class_exists('WordPress\\AiClient\\Providers\\OpenAiCompatibleImplementation\\AbstractOpenAiCompatibleModelMetadataDirectory')) {
            self::$error = true;
            return;
        }
        require_once __DIR__ . '/GapGPT/Module.php';
        $registry = AiClient::defaultRegistry();
        GapGPT\Module::register($registry);
        do_action('ahoura_connector_register_providers', $registry);
    }
    public static function notice(): void {
        if (self::$error && current_user_can('manage_options')) {
            echo '<div class="notice notice-warning"><p>' . esc_html__('Ahoura Connector requires the WordPress AI Client with OpenAI-compatible provider support.', 'ahoura-connector') . '</p></div>';
        }
    }
    public static function menu(): void {
        add_menu_page('Ahoura Connector', 'Ahoura Connector', 'manage_options', 'ahoura-connector', [self::class, 'dashboard'], 'dashicons-admin-links');
    }
    public static function dashboard(): void {
        if (!current_user_can('manage_options')) { wp_die(esc_html__('Access denied.', 'ahoura-connector')); }
        $registered = class_exists(AiClient::class) && AiClient::defaultRegistry()->hasProvider('gapgpt');
        ?>
        <div class="wrap"><h1>Ahoura Connector</h1>
        <div style="max-width:900px;background:#172b46;color:white;padding:32px;border-radius:12px;margin:20px 0"><h2 style="color:white;font-size:26px;margin-top:0">AI Connector Hub</h2><p><?php esc_html_e('Native AI integrations for WordPress.', 'ahoura-connector'); ?></p><p><a class="button button-primary" href="<?php echo esc_url(admin_url('options-connectors.php')); ?>"><?php esc_html_e('Open WordPress Connectors', 'ahoura-connector'); ?></a></p></div>
        <div class="card"><h2>GapGPT</h2><p><?php echo esc_html($registered ? __('Provider registered. Configure the API key in WordPress Connectors.', 'ahoura-connector') : __('Provider not registered.', 'ahoura-connector')); ?></p><p><a href="https://gapgpt.ir/platform-v2" target="_blank" rel="noopener noreferrer">GapGPT Platform V2</a></p></div>
        <div class="card"><h2>Model selection &amp; billing</h2><p>Choose a priced text model in the AI Writer. Default: gpt-4o-mini. Price snapshot: 2026-12-08. <a href="https://aigap.app/platform-v2/pricing" target="_blank" rel="noopener noreferrer">Current rates</a>.</p><p>Live wallet balance unavailable through verified public API. <a href="https://gapgpt.ir/platform-v2" target="_blank" rel="noopener noreferrer">View wallet balance</a></p></div><div class="card"><h2>Majid Ahmadi | مجید احمدی</h2><p><?php esc_html_e('Developer and maintainer', 'ahoura-connector'); ?></p><p><a href="https://ahoura-group.ir/" target="_blank" rel="noopener noreferrer">ahoura-group.ir</a></p><p>Version <?php echo esc_html(VERSION); ?></p></div></div>
        <?php
    }
}
