<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiTemplateMultiProductButtonSectionArray;
use \InfobipSDK\Enums\MessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateMultiProductButton extends DTO
{
    #[Required]
    public MessagesApiTemplateButtonType $type;

    #[Length(min: 0, max: 3000)]
    public string $productId;

    #[Required, Length(min: 1, max: 10)]
    public MessagesApiTemplateMultiProductButtonSectionArray $sections;
}
