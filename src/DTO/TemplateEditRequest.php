<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\{EditSubCategory, NewTemplateCategory};
use \SDKRuntime\Models\DTO;

final class TemplateEditRequest extends DTO
{
    public NewTemplateCategory $category;

    public Platform $platform;

    public stdClass $structure;

    public EditSubCategory $subCategory;

    public EditValidityPeriod $validityPeriod;
}
