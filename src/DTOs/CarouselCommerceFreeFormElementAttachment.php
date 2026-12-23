<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselCommerceFreeFormElementAttachmentButtons;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CarouselCommerceFreeFormElementAttachment extends DTO
{
    #[Required, Items(min: 1, max: 2)]
    public CarouselCommerceFreeFormElementAttachmentButtons $buttons;

    public CommerceFreeForm $commerce;

    public ShortDescriptionCoupon $coupon;

    #[Required]
    public Image2 $image;
}
