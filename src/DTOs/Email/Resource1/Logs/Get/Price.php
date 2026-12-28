<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource1\Logs\Get;

use \SDKRuntime\Models\DTO;

final class Price extends DTO
{
    public string $currency;

    public float $pricePerMessage;
}
