<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class CheckSimSwapResponse422 extends DTO
{
    public ?ErrorDto $error;

    public stdClass $networkInfo;

    public string $requestId;

    public ?bool $simSwapOccurred;
}
