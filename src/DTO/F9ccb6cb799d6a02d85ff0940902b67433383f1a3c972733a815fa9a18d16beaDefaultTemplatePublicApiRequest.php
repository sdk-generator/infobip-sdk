<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaEditSubCategory,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLanguage,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaNewTemplateCategory
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplatePublicApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaNewTemplateCategory $category;

    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLanguage $language;

    #[Required, Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $name;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaPlatform $platform;

    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaDefaultTemplateStructureApiData $structure;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaValidityPeriodApiData $validityPeriod;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaEditSubCategory $subCategory;
}
