<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Advanced\Post;

use \InfobipSDK\DTOs\ErrorDto;
use \InfobipSDK\Enums\Status22;
use \SDKRuntime\Models\DTO;

final class Response500 extends DTO
{
    public ?ErrorDto $error;

    public Status22 $status;

    public string $token;
}
