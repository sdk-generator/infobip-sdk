<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mms\Resource1\Inbox\Reports\Get;

use \SDKRuntime\Models\DTO;

final class Price extends DTO
{
    public string $currency;

    public float $pricePerMessage;
}
