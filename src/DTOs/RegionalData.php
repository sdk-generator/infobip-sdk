<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RegionalData extends DTO
{
    public IndiaDltOptions4 $indiaDlt;

    public KoreaOptions $korea;
}
