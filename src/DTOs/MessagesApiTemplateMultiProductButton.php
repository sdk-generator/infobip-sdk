<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiTemplateMultiProductButtonSections;
use \InfobipSDK\Enums\MessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateMultiProductButton extends DTO
{
    #[Required]
    public MessagesApiTemplateButtonType $type;

    #[Length(min: 0, max: 3000)]
    public string $productId;

    #[Items(min: 1, max: 10)]
    public MessagesApiTemplateMultiProductButtonSections $sections;
}
