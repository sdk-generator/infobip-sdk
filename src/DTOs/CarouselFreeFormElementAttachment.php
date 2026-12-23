<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselFreeFormElementAttachmentButtons;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CarouselFreeFormElementAttachment extends DTO
{
    #[Required, Items(min: 1, max: 2)]
    public CarouselFreeFormElementAttachmentButtons $buttons;

    public ShortDescriptionCoupon $coupon;

    #[Required]
    public Image2 $image;
}
