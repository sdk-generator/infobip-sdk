<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\Simswap\Resource1\Check\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public stdClass $networkInfo;

    public string $requestId;

    public ?bool $simSwapOccurred;
}
