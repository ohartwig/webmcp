<?php

declare(strict_types=1);

namespace Koh\WebMcp\Domain\Model;

/**
 * Builds the WebMCP `outputSchema` of a tool (Chrome 159): the JSON Schema of
 * the value the tool's execute callback resolves with.
 *
 * Every tool resolves with the API's success envelope, `{"success": true,
 * "data": {...}}` — a failed call rejects instead of resolving — so the schema
 * is that envelope around the tool's own data schema.
 */
final class ToolOutputSchema
{
    /**
     * @param array<string, mixed> $dataSchema JSON Schema of the `data` member
     *
     * @return array<string, mixed>
     */
    public static function envelope(array $dataSchema): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'success' => ['type' => 'boolean', 'const' => true],
                'data' => $dataSchema,
            ],
            'required' => ['success', 'data'],
        ];
    }

    private function __construct() {}
}
