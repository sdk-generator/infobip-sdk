<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Advanced\Post;

use \InfobipSDK\DTOs\ErrorDto;
use \InfobipSDK\Enums\Mi\Verification\Resource1\Verify\Advanced\Post\Response422Status;
use \SDKRuntime\Models\DTO;

final class Response422 extends DTO
{
    public ?ErrorDto $error;

    public Response422Status $status;

    public string $token;
}
