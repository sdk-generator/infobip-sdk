<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\NumberIntelligence\Resource1\Query\Post;

use \InfobipSDK\DTOs\ErrorDto;
use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    public ?ErrorDto $error;

    public string $token;
}
