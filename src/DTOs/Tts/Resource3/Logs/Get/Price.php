<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Logs\Get;

use \SDKRuntime\Models\DTO;

final class Price extends DTO
{
    public string $currency;

    public float $pricePerSecond;
}
