<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateUrlWithTextButton extends DTO
{
    #[Required]
    public MessagesApiTemplateButtonType $type;

    #[Required, Length(min: 0, max: 28)]
    public string $text;

    #[Required, Length(min: 0, max: 500)]
    public string $url;

    #[Length(min: 0, max: 500)]
    public string $urlPc;
}
