<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GenericInstagramDmTemplateElementArray;
use \InfobipSDK\Enums\InstagramDmOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InstagramDmOutboundCarouselContent extends DTO
{
    public InstagramDmOutboundContentType $type;

    #[Required, Length(min: 1, max: 10)]
    public GenericInstagramDmTemplateElementArray $elements;
}
