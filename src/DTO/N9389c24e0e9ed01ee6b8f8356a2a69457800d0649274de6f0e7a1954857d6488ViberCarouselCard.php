<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberCarouselCardButtons;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberCarouselCard extends DTO
{
    #[Items(min: 0, max: 2)]
    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberCarouselCardButtons $buttons;

    #[Required, Pattern(''), Length(min: 0, max: 1000)]
    public string $mediaUrl;

    #[Required, Length(min: 2, max: 38)]
    public string $text;
}
