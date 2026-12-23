<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ViberTemplateResponseBody, ViberTemplateResponseParams};
use \InfobipSDK\Enums\{TemplateCategory, TemplateStatus2};
use \SDKRuntime\Models\DTO;

final class ViberTemplateResponse extends DTO
{
    public ViberTemplateResponseBody $body;

    public TemplateCategory $category;

    public int $createdAt;

    public int $lastModified;

    public string $name;

    public ViberTemplateResponseParams $params;

    public string $sender;

    public TemplateStatus2 $status;

    public string $templateId;

    public string $version;
}
