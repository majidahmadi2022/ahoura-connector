<?php
namespace Ahoura\Connector\GapGPT;
use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface;
if (!defined('ABSPATH')) { exit; }
final class Availability implements ProviderAvailabilityInterface {
    private $directory;
    public function __construct(ModelMetadataDirectoryInterface $directory) { $this->directory = $directory; }
    public function isConfigured(): bool {
        try { return !empty($this->directory->listModelMetadata()); }
        catch (\Throwable $error) { return false; }
    }
}
