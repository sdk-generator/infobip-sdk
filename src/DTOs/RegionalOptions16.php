<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RegionalOptions16 extends DTO
{
    public IndiaDltOptions2 $indiaDlt;

    public SouthKoreaOptions $southKorea;

    public TurkeyIysOptions $turkeyIys;
}
