<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TextTemplateButtons;
use \InfobipSDK\Enums\BrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TextTemplate extends DTO
{
    #[Required]
    public BrandMessagesTemplateTypes $type;

    public TextTemplateButtons $buttons;

    public GeneralTemplateCoupon $coupon;

    #[Length(min: 1, max: 1300)]
    public string $text;
}
