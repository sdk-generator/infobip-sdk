<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Synchronous\Post;

use \InfobipSDK\DTOs\ErrorDto;
use \InfobipSDK\Enums\Result4;
use \SDKRuntime\Models\DTO;

final class Response500 extends DTO
{
    public ?ErrorDto $error;

    public Result4 $result;

    public string $token;
}
