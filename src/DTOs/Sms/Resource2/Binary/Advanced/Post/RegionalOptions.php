<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post;

use \InfobipSDK\DTOs\IndiaDltOptions;
use \SDKRuntime\Models\DTO;

final class RegionalOptions extends DTO
{
    public IndiaDltOptions $indiaDlt;

    public SouthKoreaOptions $southKorea;

    public TurkeyIysOptions $turkeyIys;
}
