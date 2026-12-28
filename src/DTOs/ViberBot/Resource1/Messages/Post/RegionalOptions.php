<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ViberBot\Resource1\Messages\Post;

use \InfobipSDK\DTOs\{SouthKoreaOptions, TurkeyIysOptions};
use \SDKRuntime\Models\DTO;

final class RegionalOptions extends DTO
{
    public IndiaDltOptions $indiaDlt;

    public SouthKoreaOptions $southKorea;

    public TurkeyIysOptions $turkeyIys;
}
