<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class WhatsAppEventOptions extends DTO
{
    public Platform $platform;

    public ValidityPeriod2 $validityPeriod;
}
