<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Verification\Resource1\ZeroRated\Init\Post;

use \InfobipSDK\DTOs\ErrorDto;
use \SDKRuntime\Models\DTO;

final class Response500 extends DTO
{
    public ?ErrorDto $error;

    public string $token;
}
