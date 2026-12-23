<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ZaloOutboundTemplateContentTemplateData;
use \InfobipSDK\Enums\ZaloOutboundContentType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ZaloOutboundTemplateContent extends DTO
{
    #[Required]
    public ZaloOutboundContentType $type;

    public ZaloOutboundTemplateContentTemplateData $templateData;

    #[Format('int32')]
    public int $templateName;
}
