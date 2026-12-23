<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0OptInCarouselFacebookTemplatePayloadElements;
use \InfobipSDK\Enums\{
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookTemplatePayloadType,
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ImageAspectRatio
};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0OptInCarouselFacebookTemplatePayload extends DTO
{
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookTemplatePayloadType $type;

    #[Items(min: 1, max: 5)]
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0OptInCarouselFacebookTemplatePayloadElements $elements;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ImageAspectRatio $imageAspectRatio;

    public string $notificationMessagesTimezone;
}
