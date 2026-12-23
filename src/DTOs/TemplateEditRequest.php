<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\{EditSubCategory, TemplateEditRequestCategory};
use \SDKRuntime\Models\DTO;

final class TemplateEditRequest extends DTO
{
    public TemplateEditRequestCategory $category;

    public Platform $platform;

    public stdClass $structure;

    public EditSubCategory $subCategory;

    public EditValidityPeriod $validityPeriod;
}
