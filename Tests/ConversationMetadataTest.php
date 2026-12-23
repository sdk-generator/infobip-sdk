<?php

declare(strict_types=1);

namespace SdkTests;

use \InfobipSDK\Api\Ccaas1ConversationsMetadataApi;
use \InfobipSDK\DTOs\StatusCodeResponse;
use \InfobipSDK\Enums\StatusCode;
use \PHPUnit\Framework\TestCase;
use \ReflectionMethod;
use \SDKRuntime\Models\ValidationException;
use \stdClass;

final class ConversationMetadataTest extends TestCase
{
    public function testMetadataWritesShareOneStatusResponse(): void
    {
        foreach (['patchByConversationId', 'putByConversationId'] as $method) {
            $operation = new ReflectionMethod(Ccaas1ConversationsMetadataApi::class, $method);
            self::assertSame(StatusCodeResponse::class, (string) $operation->getReturnType());
        }

        $data = (object) ['statusCode' => 'SUCCESS', 'message' => 'Updated'];
        $response = StatusCodeResponse::hydrate($data);
        self::assertSame(StatusCode::SUCCESS, $response->statusCode);
        self::assertEquals($data, $response->payload());
    }

    public function testEmptyMetadataFailsBeforeConnecting(): void
    {
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('minProperties');
        Ccaas1ConversationsMetadataApi::patchByConversationId('123', new stdClass());
    }
}
