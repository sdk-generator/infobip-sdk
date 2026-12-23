<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Category2, F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLanguage};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N8cb345d2b2e2a0cd5a7383bf2012768938eaa465c6e4f6554958ac7f4a58aa3fV1TemplatePublicApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public Category2 $category;

    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLanguage $language;

    #[Required, Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $name;

    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1TemplateStructureApiData $structure;
}
