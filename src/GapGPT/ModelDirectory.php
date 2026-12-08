<?php
namespace Ahoura\Connector\GapGPT;
use WordPress\AiClient\Providers\Http\DTO\Request;
use WordPress\AiClient\Providers\Http\DTO\Response;
use WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Providers\Models\Enums\CapabilityEnum;
use WordPress\AiClient\Providers\OpenAiCompatibleImplementation\AbstractOpenAiCompatibleModelMetadataDirectory;
if (!defined('ABSPATH')) { exit; }
final class ModelDirectory extends AbstractOpenAiCompatibleModelMetadataDirectory {
    protected function createRequest(HttpMethodEnum $method, string $path, array $headers = [], $data = null): Request {
        return new Request($method, Provider::url($path), $headers, $data);
    }
    protected function parseResponseToModelMetadataList(Response $response): array {
        $data = $response->getData();
        $models = [];
        if (!is_array($data) || !isset($data['data']) || !is_array($data['data'])) { return []; }
        foreach ($data['data'] as $entry) {
            if (!is_array($entry) || !isset($entry['id']) || !is_string($entry['id']) || $entry['id'] === '') { continue; }
            $id = $entry['id'];
            // Exclude known non-chat families; the catalogue does not guarantee capabilities.
            if (preg_match('/embedding|whisper|transcri|tts|speech|dall-e|image|rerank|moderation|video|audio|sora|flux/i', $id)) { continue; }
            $models[$id] = new ModelMetadata($id, $id, [CapabilityEnum::textGeneration()], []);
        }
        return array_values($models);
    }
}
