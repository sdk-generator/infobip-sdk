<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    DefaultTemplateApiResponseQuality, DefaultTemplateApiResponseSubCategory, Language2, Status4, WhatsAppCategory
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DefaultTemplateApiResponse extends DTO
{
    public int $businessAccountId;

    public WhatsAppCategory $category;

    public string $createdAt;

    public string $id;

    public Language2 $language;

    public string $lastUpdatedAt;

    public string $libraryTemplateName;

    public string $name;

    public Platform $platform;

    public DefaultTemplateApiResponseQuality $quality;

    public Status4 $status;

    #[Required]
    public DefaultTemplateStructureApiData $structure;

    public ValidityPeriodApiData $validityPeriod;

    public DefaultTemplateApiResponseSubCategory $subCategory;
}
