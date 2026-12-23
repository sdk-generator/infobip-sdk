<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ImageWideTemplateButtons;
use \InfobipSDK\Enums\BrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class ImageWideTemplate extends DTO
{
    #[Required]
    public BrandMessagesTemplateTypes $type;

    #[Items(min: 1, max: 2)]
    public ImageWideTemplateButtons $buttons;

    public WideAndVideoTemplateCoupon $coupon;

    public Image3 $image;

    #[Length(min: 1, max: 76)]
    public string $text;
}
