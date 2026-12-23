<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0NotificationMessagesCtaText;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0OptInCarouselTemplateElement extends DTO
{
    #[Pattern('')]
    public string $imageUrl;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0NotificationMessagesCtaText $notificationMessagesCtaText;

    #[Required, Length(min: 1)]
    public string $payload;

    #[Required, Length(min: 0, max: 65)]
    public string $title;
}
