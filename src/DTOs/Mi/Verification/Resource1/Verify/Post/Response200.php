<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\Verify\Post;

use \InfobipSDK\Enums\Status21;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $deviceRedirectUrl;

    public Status21 $status;

    public string $token;
}
