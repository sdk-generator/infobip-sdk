<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OptInCarouselFacebookTemplatePayloadElements;
use \InfobipSDK\Enums\{FacebookTemplatePayloadType, ImageAspectRatio};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class OptInCarouselFacebookTemplatePayload extends DTO
{
    public FacebookTemplatePayloadType $type;

    #[Items(min: 1, max: 5)]
    public OptInCarouselFacebookTemplatePayloadElements $elements;

    public ImageAspectRatio $imageAspectRatio;

    public string $notificationMessagesTimezone;
}
