<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Language2, NewTemplateCategory};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AuthenticationTemplatePublicApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public NewTemplateCategory $category;

    #[Required]
    public Language2 $language;

    #[Required, Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $name;

    public Platform $platform;

    #[Required]
    public AuthenticationTemplateStructureApiData $structure;

    public ValidityPeriodApiData $validityPeriod;
}
