<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Category, FieldType};
use \SDKRuntime\Models\DTO;

final class DocumentRequirementSpec extends DTO
{
    public FieldType $type;

    public Attachment4 $attachment;

    public Category $category;

    public string $description;

    public string $key;

    public bool $multipleValuesSupported;

    public string $name;

    public bool $required;
}
