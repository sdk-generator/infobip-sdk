<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ViberBotMessage;

use \InfobipSDK\DTOs\{SouthKoreaOptions, TurkeyIysOptions};
use \SDKRuntime\Models\DTO;

final class RegionalOptions extends DTO
{
    public IndiaDltOptions $indiaDlt;

    public SouthKoreaOptions $southKorea;

    public TurkeyIysOptions $turkeyIys;
}
