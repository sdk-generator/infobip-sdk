<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CheckSimSwapResponse500 extends DTO
{
    public ?ErrorDto $error;

    public ?ErrorDto $networkInfo;

    public string $requestId;

    public ?bool $simSwapOccurred;
}
