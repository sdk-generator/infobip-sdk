<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GenericFacebookTemplatePayloadElements;
use \InfobipSDK\Enums\FacebookTemplatePayloadType;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class GenericFacebookTemplatePayload extends DTO
{
    public FacebookTemplatePayloadType $type;

    #[Items(min: 1, max: 10)]
    public GenericFacebookTemplatePayloadElements $elements;
}
