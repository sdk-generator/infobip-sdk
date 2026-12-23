<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselApiDataCards;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CarouselApiData extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public CarouselApiDataCards $cards;
}
