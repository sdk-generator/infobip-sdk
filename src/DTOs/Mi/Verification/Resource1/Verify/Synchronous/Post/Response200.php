<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Synchronous\Post;

use \InfobipSDK\Enums\Result3;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Result3 $result;

    public string $token;
}
