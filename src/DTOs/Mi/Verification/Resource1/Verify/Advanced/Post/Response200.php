<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Advanced\Post;

use \InfobipSDK\Enums\Status23;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Status23 $status;

    public string $token;
}
