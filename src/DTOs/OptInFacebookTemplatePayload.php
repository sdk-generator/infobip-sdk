<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{FacebookTemplatePayloadType, ImageAspectRatio, NotificationMessagesCtaText};
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class OptInFacebookTemplatePayload extends DTO
{
    public FacebookTemplatePayloadType $type;

    public ImageAspectRatio $imageAspectRatio;

    #[Pattern('')]
    public string $imageUrl;

    public NotificationMessagesCtaText $notificationMessagesCtaText;

    public string $notificationMessagesTimezone;

    #[Length(min: 1)]
    public string $payload;

    #[Length(min: 0, max: 65)]
    public string $title;
}
