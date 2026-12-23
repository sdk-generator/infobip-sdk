<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class AppleMfbEventOptions extends DTO
{
    public Platform $platform;

    public ValidityPeriod2 $validityPeriod;
}
