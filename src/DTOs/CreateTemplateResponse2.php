<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{TemplateTag, ZbsTemplateType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateTemplateResponse2 extends DTO
{
    public string $appId;

    public string $oaId;

    public string $previewUrl;

    public string $status;

    public TemplateTag $tag;

    public string $templateId;

    public string $templateName;

    #[Required]
    public ZbsTemplateType $templateType;

    public int $timeout;
}
