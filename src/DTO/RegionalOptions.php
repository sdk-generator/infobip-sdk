<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RegionalOptions extends DTO
{
    public IndiaDltOptions $indiaDlt;

    public SouthKoreaOptions $southKorea;

    public TurkeyIysOptions $turkeyIys;
}
