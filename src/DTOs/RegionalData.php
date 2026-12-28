<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Omni\Resource1\Advanced\Post\IndiaDltOptions;
use \SDKRuntime\Models\DTO;

final class RegionalData extends DTO
{
    public IndiaDltOptions $indiaDlt;

    public KoreaOptions $korea;
}
