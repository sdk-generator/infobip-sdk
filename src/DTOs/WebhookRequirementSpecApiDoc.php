<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Category, FieldType};
use \SDKRuntime\Models\DTO;

final class WebhookRequirementSpecApiDoc extends DTO
{
    public WebhookAttachmentApiDoc $attachment;

    public Category $category;

    public string $description;

    public string $key;

    public bool $multipleValuesSupported;

    public string $name;

    public bool $required;

    public FieldType $type;
}
