<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundProviderTemplateContentParameters;
use \InfobipSDK\Enums\RcsOutboundMessageContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundProviderTemplateContent extends DTO
{
    public RcsOutboundProviderTemplateContentParameters $parameters;

    #[Required, Length(min: 1)]
    public string $templateId;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
