<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ImageTemplateButtons;
use \InfobipSDK\Enums\BrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ImageTemplate extends DTO
{
    #[Required]
    public BrandMessagesTemplateTypes $type;

    public ImageTemplateButtons $buttons;

    public GeneralTemplateCoupon $coupon;

    public Image3 $image;

    #[Length(min: 1, max: 1300)]
    public string $text;
}
