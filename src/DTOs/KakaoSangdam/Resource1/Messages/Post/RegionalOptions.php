<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post;

use \InfobipSDK\DTOs\{IndiaDltOptions, SouthKoreaOptions, TurkeyIysOptions};
use \SDKRuntime\Models\DTO;

final class RegionalOptions extends DTO
{
    public IndiaDltOptions $indiaDlt;

    public SouthKoreaOptions $southKorea;

    public TurkeyIysOptions $turkeyIys;
}
