<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{Category, FieldType};
use \SDKRuntime\Models\DTO;

final class IntegerRequirementSpec extends DTO
{
    public FieldType $type;

    public Category $category;

    public string $description;

    public string $key;

    public bool $multipleValuesSupported;

    public string $name;

    public Strings $options;

    public bool $required;

    public IntegerRequirementValidation $validation;
}
