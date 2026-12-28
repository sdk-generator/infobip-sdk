<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OptInCarouselTemplateElementArray;
use \InfobipSDK\Enums\{FacebookTemplatePayloadType, ImageAspectRatio};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OptInCarouselFacebookTemplatePayload extends DTO
{
    public FacebookTemplatePayloadType $type;

    #[Required, Length(min: 1, max: 5)]
    public OptInCarouselTemplateElementArray $elements;

    public ImageAspectRatio $imageAspectRatio;

    public string $notificationMessagesTimezone;
}
