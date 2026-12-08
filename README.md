# Ahoura Connector 1.4.0

By Majid Ahmadi (https://ahoura-group.ir/).

Requires WordPress 7.0+ with its bundled OpenAI-compatible AI Client and PHP 7.4+. Install ZIP, activate, then go to Settings > Connectors and configure GapGPT with its API key (without the Bearer prefix). The Ahoura dashboard is informational only. No duplicate key store or telemetry.

The native AI Client handles authentication, transport and chat response parsing. GapGPT uses https://api.gapgpt.app/v1, GET /models and POST /chat/completions. Model discovery excludes recognizable non-chat model names; the heuristic is not an authoritative capability catalogue. Only basic text generation is advertised; advanced model options are not guaranteed. Requests send prompts to GapGPT and may incur charges.

## Smoke test (WP-CLI)

After configuring the key and verifying account credit, run `wp eval 'var_export(\WordPress\AiClient\AiClient::defaultRegistry()->getRegisteredProviderIds());'` and check for gapgpt. Then run `wp eval 'echo \WordPress\AiClient\AiClient::prompt("Reply with OK")->usingProviderModel("gapgpt", "gpt-4o-mini")->generateText();'` (replace the model ID with an active text model in your account). This is a paid API request.

## Extending

Add a provider module under src/ and register it using the `ahoura_connector_register_providers` action, which receives the native registry. Each module should own its provider, directory, availability and model classes.

## Validation

PHP syntax checked on PHP 8.4; source uses PHP 7.4-compatible language constructs. Live WordPress 7 / PHP 7.4 runtime and authenticated GapGPT integration have not been tested. Test on staging before production.

## References

- https://make.wordpress.org/core/2026/03/18/introducing-the-connectors-api-in-wordpress-7-0/
- https://make.wordpress.org/core/2026/03/24/introducing-the-ai-client-in-wordpress-7-0/
- https://aigap.app/platform-v2/docs/use-cases/openwebui

## License

See LICENSE.txt. Review GPL compatibility and GitHub public repository terms before publishing. Do not commit credentials.

## AI Writer (1.4.0)

Open a post or page and find the Ahoura AI Writer panel below the editor. Select a task, enter instructions, generate, review the editable preview, then append or replace content or apply a title/excerpt. Save manually. Supports Gutenberg and Classic Editor; replacement converts output into plain paragraph blocks and removes previous block formatting. Requests use the native AI Client with GapGPT explicitly selected; API keys remain in Connectors. Content is transmitted to GapGPT on request and may incur charges. Users with permission to edit a post may invoke generation. PHP syntax and JS syntax are checked; live WordPress and authenticated API integration require staging testing.

## Model selection and billing (1.4.0)
Choose any listed priced text model in the writer. Default is gpt-4o-mini; no automatic fallback. The catalogue is a static snapshot of https://aigap.app/platform-v2/pricing retrieved 2026-12-08, not a live entitlement list. Structured classification-only Jev models are omitted. The registry resolves the chosen model at request time. Rates exclude cached-token discounts; example costs and reported token-based costs are estimates, not wallet debits. The wallet link and error diagnostics remain. Output limit remains 2048 tokens. Live tests require a configured WordPress site and valid API key.
