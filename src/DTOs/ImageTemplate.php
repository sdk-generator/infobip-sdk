<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ImageTemplate\Buttons;
use \InfobipSDK\DTOs\KakaoBrandMessages\Resource1\Templates\Post\Image;
use \InfobipSDK\Enums\BrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ImageTemplate extends DTO
{
    #[Required]
    public BrandMessagesTemplateTypes $type;

    public Buttons $buttons;

    public GeneralTemplateCoupon $coupon;

    #[Required]
    public Image $image;

    #[Required, Length(min: 1, max: 1300)]
    public string $text;
}
