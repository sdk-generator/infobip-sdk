<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundUtilityMessageContentButtons;
use \InfobipSDK\Enums\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundUtilityMessageContent extends DTO
{
    #[Required]
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundContentType $type;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityBodyComponent $body;

    #[Items(min: 0, max: 3)]
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundUtilityMessageContentButtons $buttons;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityHeaderComponent $header;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0Language $language;

    #[Pattern('^[a-z0-9_]+$'), Length(min: 0, max: 199)]
    public string $templateName;
}
