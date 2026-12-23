<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Simswap\Resource1\Check\Post;

use \stdClass;
use \InfobipSDK\DTOs\ErrorDto;
use \SDKRuntime\Models\DTO;

final class Response422 extends DTO
{
    public ?ErrorDto $error;

    public stdClass $networkInfo;

    public string $requestId;

    public ?bool $simSwapOccurred;
}
