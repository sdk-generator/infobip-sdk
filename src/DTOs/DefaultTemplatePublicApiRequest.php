<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{DefaultTemplatePublicApiRequestCategory, DefaultTemplatePublicApiRequestSubCategory, Language2};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DefaultTemplatePublicApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public DefaultTemplatePublicApiRequestCategory $category;

    #[Required]
    public Language2 $language;

    #[Required, Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $name;

    public Platform $platform;

    #[Required]
    public DefaultTemplateStructureApiData $structure;

    public ValidityPeriodApiData $validityPeriod;

    public DefaultTemplatePublicApiRequestSubCategory $subCategory;
}
