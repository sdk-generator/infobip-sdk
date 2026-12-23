<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MarketingMessageFacebookTemplatePayloadElements;
use \InfobipSDK\Enums\FacebookTemplatePayloadType;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class MarketingMessageFacebookTemplatePayload extends DTO
{
    public FacebookTemplatePayloadType $type;

    #[Items(min: 1, max: 10)]
    public MarketingMessageFacebookTemplatePayloadElements $elements;
}
