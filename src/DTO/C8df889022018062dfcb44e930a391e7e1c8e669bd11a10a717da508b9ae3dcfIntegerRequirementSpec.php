<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfCategory,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfFieldType
};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfIntegerRequirementSpec extends DTO
{
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfFieldType $type;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfCategory $category;

    public string $description;

    public string $key;

    public bool $multipleValuesSupported;

    public string $name;

    public Strings $options;

    public bool $required;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfIntegerRequirementValidation $validation;
}
