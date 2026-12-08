<?php

declare(strict_types=1);

namespace Koh\WebMcp\Tests\Unit\Domain\Model;

use Koh\WebMcp\Domain\Model\ToolOutputSchema;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ToolOutputSchemaTest extends TestCase
{
    #[Test]
    public function wrapsTheDataSchemaInTheSuccessEnvelope(): void
    {
        $data = ['type' => 'object', 'properties' => ['total' => ['type' => 'integer']]];

        self::assertSame(
            [
                'type' => 'object',
                'properties' => [
                    'success' => ['type' => 'boolean', 'const' => true],
                    'data' => $data,
                ],
                'required' => ['success', 'data'],
            ],
            ToolOutputSchema::envelope($data),
        );
    }
}
