<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Resources\Resource1\Requests\Get\Attachment;
use \InfobipSDK\Enums\{Category, FieldType};
use \SDKRuntime\Models\DTO;

final class DocumentRequirementSpec extends DTO
{
    public FieldType $type;

    public Attachment $attachment;

    public Category $category;

    public string $description;

    public string $key;

    public bool $multipleValuesSupported;

    public string $name;

    public bool $required;
}
