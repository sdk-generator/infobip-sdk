<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ViberTemplateResponseNoDatesBody, ViberTemplateResponseNoDatesParams};
use \InfobipSDK\Enums\{TemplateCategory, TemplateStatus2};
use \SDKRuntime\Models\DTO;

final class ViberTemplateResponseNoDates extends DTO
{
    public ViberTemplateResponseNoDatesBody $body;

    public TemplateCategory $category;

    public string $name;

    public ViberTemplateResponseNoDatesParams $params;

    public string $sender;

    public TemplateStatus2 $status;

    public string $templateId;

    public string $version;
}
