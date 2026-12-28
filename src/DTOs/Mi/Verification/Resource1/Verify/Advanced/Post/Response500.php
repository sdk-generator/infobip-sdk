<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Advanced\Post;

use \InfobipSDK\DTOs\ErrorDto;
use \InfobipSDK\Enums\Mi\Verification\Resource1\Verify\Advanced\Post\Response400Status;
use \SDKRuntime\Models\DTO;

final class Response500 extends DTO
{
    public ?ErrorDto $error;

    public Response400Status $status;

    public string $token;
}
