<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberCarouselButtonArray;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ViberCarouselCard extends DTO
{
    #[Length(min: 0, max: 2)]
    public ViberCarouselButtonArray $buttons;

    #[Required, Pattern(''), Length(min: 0, max: 1000)]
    public string $mediaUrl;

    #[Required, Length(min: 2, max: 38)]
    public string $text;
}
