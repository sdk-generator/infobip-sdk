<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundMarketingMessageContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    #[Length(min: 1)]
    public string $campaignId;

    #[Discriminator('type', ['TEMPLATE' => FacebookOutboundMarketingTemplateContent::class, 'TEXT' => FacebookOutboundMarketingTextContent::class])]
    public FacebookOutboundMarketingTemplateContent|FacebookOutboundMarketingTextContent $content;
}
