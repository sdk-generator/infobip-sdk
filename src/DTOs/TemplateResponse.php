<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TemplateResponseCategory;
use \InfobipSDK\Enums\TemplateStatusPushEventChange\Status;
use \InfobipSDK\Enums\TemplateUpdatePushEvent\Language;
use \SDKRuntime\Models\DTO;

final class TemplateResponse extends DTO
{
    public int $businessAccountId;

    public TemplateResponseCategory $category;

    public string $id;

    public Language $language;

    public string $name;

    public Status $status;

    public V1TemplateStructureApiData $structure;
}
