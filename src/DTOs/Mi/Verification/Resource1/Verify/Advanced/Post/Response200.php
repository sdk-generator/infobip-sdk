<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Advanced\Post;

use \InfobipSDK\Enums\Mi\Verification\Resource1\Verify\Advanced\Post\Response200Status;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Response200Status $status;

    public string $token;
}
