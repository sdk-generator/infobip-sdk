<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\NotificationMessagesCtaText;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class OptInCarouselTemplateElement extends DTO
{
    #[Pattern('')]
    public string $imageUrl;

    public NotificationMessagesCtaText $notificationMessagesCtaText;

    #[Required, Length(min: 1)]
    public string $payload;

    #[Required, Length(min: 0, max: 65)]
    public string $title;
}
