<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CheckSimSwapResponse500 extends DTO
{
    public ?C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeErrorDto $error;

    public ?C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeErrorDto $networkInfo;

    public string $requestId;

    public ?bool $simSwapOccurred;
}
