<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\{Category4, EditSubCategory};
use \SDKRuntime\Models\DTO;

final class TemplateEditRequest extends DTO
{
    public Category4 $category;

    public Platform $platform;

    public stdClass $structure;

    public EditSubCategory $subCategory;

    public EditValidityPeriod $validityPeriod;
}
