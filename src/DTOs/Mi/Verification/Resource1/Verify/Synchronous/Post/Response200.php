<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Synchronous\Post;

use \InfobipSDK\Enums\Mi\Verification\Resource1\Verify\Synchronous\Post\Response200Result;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Response200Result $result;

    public string $token;
}
