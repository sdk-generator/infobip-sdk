<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselCommerceFreeFormElementAttachment\Buttons;
use \InfobipSDK\DTOs\CarouselCommerceFreeFormElementAttachment\Image;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselCommerceFreeFormElementAttachment extends DTO
{
    #[Required, Length(min: 1, max: 2)]
    public Buttons $buttons;

    public CommerceFreeForm $commerce;

    public ShortDescriptionCoupon $coupon;

    #[Required]
    public Image $image;
}
