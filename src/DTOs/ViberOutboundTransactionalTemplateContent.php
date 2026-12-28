<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\ViberOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundTransactionalTemplateContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    #[Required]
    public string $language;

    public StringMap $parameters;

    #[Required, Length(min: 1)]
    public string $templateId;
}
