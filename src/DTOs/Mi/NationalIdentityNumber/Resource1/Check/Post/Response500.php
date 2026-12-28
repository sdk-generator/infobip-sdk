<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\NationalIdentityNumber\Resource1\Check\Post;

use \InfobipSDK\DTOs\ErrorDto;
use \SDKRuntime\Models\DTO;

final class Response500 extends DTO
{
    public ?ErrorDto $error;

    public string $token;
}
