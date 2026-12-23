<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class CheckSimSwapResponse200 extends DTO
{
    public stdClass $networkInfo;

    public string $requestId;

    public ?bool $simSwapOccurred;
}
