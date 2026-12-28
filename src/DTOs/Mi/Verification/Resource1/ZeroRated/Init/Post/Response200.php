<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\ZeroRated\Init\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $deviceRedirectUrl;

    public string $token;
}
