<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Language2, Status4, TemplateResponseCategory};
use \SDKRuntime\Models\DTO;

final class TemplateResponse extends DTO
{
    public int $businessAccountId;

    public TemplateResponseCategory $category;

    public string $id;

    public Language2 $language;

    public string $name;

    public Status4 $status;

    public V1TemplateStructureApiData $structure;
}
