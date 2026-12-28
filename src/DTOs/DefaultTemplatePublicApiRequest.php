<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{DefaultTemplateApiResponseSubCategory, TemplateEditRequestCategory};
use \InfobipSDK\Enums\Whatsapp\Resource1\Senders\BySender\Templates\Get\Language;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DefaultTemplatePublicApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public TemplateEditRequestCategory $category;

    #[Required]
    public Language $language;

    #[Required, Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $name;

    public Platform $platform;

    #[Required]
    public DefaultTemplateStructureApiData $structure;

    public ValidityPeriodApiData $validityPeriod;

    public DefaultTemplateApiResponseSubCategory $subCategory;
}
