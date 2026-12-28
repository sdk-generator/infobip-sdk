<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Synchronous\Post;

use \InfobipSDK\DTOs\ErrorDto;
use \InfobipSDK\Enums\Mi\Verification\Resource1\Verify\Synchronous\Post\Response422Result;
use \SDKRuntime\Models\DTO;

final class Response422 extends DTO
{
    public ?ErrorDto $error;

    public Response422Result $result;

    public string $token;
}
