<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ButtonFacebookTemplatePayloadButtons;
use \InfobipSDK\Enums\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookTemplatePayloadType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ButtonFacebookTemplatePayload extends DTO
{
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookTemplatePayloadType $type;

    #[Items(min: 1, max: 2147483647)]
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ButtonFacebookTemplatePayloadButtons $buttons;

    #[Length(min: 1)]
    public string $text;
}
