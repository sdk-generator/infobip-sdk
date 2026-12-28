<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\RegionalData\IndiaDltOptions;
use \SDKRuntime\Models\DTO;

final class RegionalData extends DTO
{
    public IndiaDltOptions $indiaDlt;

    public KoreaOptions $korea;
}
