<?php
namespace Ahoura\Connector\GapGPT;
use WordPress\AiClient\Providers\Http\DTO\Request;
use WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum;
use WordPress\AiClient\Providers\OpenAiCompatibleImplementation\AbstractOpenAiCompatibleTextGenerationModel;
if (!defined('ABSPATH')) { exit; }
final class TextModel extends AbstractOpenAiCompatibleTextGenerationModel {
    protected function createRequest(HttpMethodEnum $method, string $path, array $headers = [], $data = null): Request {
        return new Request($method, Provider::url($path), $headers, $data, $this->getRequestOptions());
    }
}
