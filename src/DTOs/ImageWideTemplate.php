<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ImageWideTemplate\Buttons;
use \InfobipSDK\DTOs\KakaoBrandMessages\Resource1\Templates\Post\Image;
use \InfobipSDK\Enums\BrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ImageWideTemplate extends DTO
{
    #[Required]
    public BrandMessagesTemplateTypes $type;

    #[Length(min: 1, max: 2)]
    public Buttons $buttons;

    public WideAndVideoTemplateCoupon $coupon;

    #[Required]
    public Image $image;

    #[Required, Length(min: 1, max: 76)]
    public string $text;
}
