<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCarouselApiDataCards;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCarouselApiData extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCarouselApiDataCards $cards;
}
