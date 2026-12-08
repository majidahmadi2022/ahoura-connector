<?php
namespace Ahoura\Connector\GapGPT;
use WordPress\AiClient\Providers\ApiBasedImplementation\AbstractApiProvider;
use WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface;
use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\DTO\ProviderMetadata;
use WordPress\AiClient\Providers\Enums\ProviderTypeEnum;
use WordPress\AiClient\Providers\Http\Enums\RequestAuthenticationMethod;
use WordPress\AiClient\Providers\Models\Contracts\ModelInterface;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
if (!defined('ABSPATH')) { exit; }
final class Provider extends AbstractApiProvider {
    protected static function baseUrl(): string { return 'https://api.gapgpt.app/v1'; }
    protected static function createModel(ModelMetadata $modelMetadata, ProviderMetadata $providerMetadata): ModelInterface {
        return new TextModel($modelMetadata, $providerMetadata);
    }
    protected static function createProviderMetadata(): ProviderMetadata {
        return new ProviderMetadata('gapgpt', 'GapGPT', ProviderTypeEnum::cloud(), 'https://gapgpt.ir/platform-v2', RequestAuthenticationMethod::apiKey());
    }
    protected static function createProviderAvailability(): ProviderAvailabilityInterface { return new Availability(static::modelMetadataDirectory()); }
    protected static function createModelMetadataDirectory(): ModelMetadataDirectoryInterface { return new ModelDirectory(); }
}
