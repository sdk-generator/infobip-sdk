<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FacebookOutboundUtilityMessageContent\Buttons;
use \InfobipSDK\DTOs\FacebookOutboundUtilityMessageContent\Language;
use \InfobipSDK\Enums\FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundUtilityMessageContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    #[Required]
    public UtilityBodyComponent $body;

    #[Length(min: 0, max: 3)]
    public Buttons $buttons;

    public UtilityHeaderComponent $header;

    #[Required]
    public Language $language;

    #[Required, Pattern('^[a-z0-9_]+$'), Length(min: 0, max: 199)]
    public string $templateName;
}
