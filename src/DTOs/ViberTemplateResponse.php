<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{TemplateBodyArray, TemplateParamArray};
use \InfobipSDK\Enums\{TemplateCategory, TemplateStatus};
use \SDKRuntime\Models\DTO;

final class ViberTemplateResponse extends DTO
{
    public TemplateBodyArray $body;

    public TemplateCategory $category;

    public int $createdAt;

    public int $lastModified;

    public string $name;

    public TemplateParamArray $params;

    public string $sender;

    public TemplateStatus $status;

    public string $templateId;

    public string $version;
}
