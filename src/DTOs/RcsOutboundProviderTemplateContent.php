<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundProviderTemplateContent\ParameterArray;
use \InfobipSDK\Enums\RcsOutboundMessageContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundProviderTemplateContent extends DTO
{
    public ParameterArray $parameters;

    #[Required, Length(min: 1)]
    public string $templateId;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
