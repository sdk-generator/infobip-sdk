<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\VoiceReportsResponse;

use \SDKRuntime\Models\DTO;

final class Price extends DTO
{
    public string $currency;

    public float $pricePerSecond;
}
