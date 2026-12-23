<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FacebookOutboundUtilityMessageContentButtons;
use \InfobipSDK\Enums\FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundUtilityMessageContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    public UtilityBodyComponent $body;

    #[Items(min: 0, max: 3)]
    public FacebookOutboundUtilityMessageContentButtons $buttons;

    public UtilityHeaderComponent $header;

    public Language2 $language;

    #[Pattern('^[a-z0-9_]+$'), Length(min: 0, max: 199)]
    public string $templateName;
}
