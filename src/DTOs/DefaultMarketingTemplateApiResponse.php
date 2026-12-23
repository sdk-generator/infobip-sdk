<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{DefaultMarketingTemplateApiResponseQuality, Language2, Status4, WhatsAppCategory};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DefaultMarketingTemplateApiResponse extends DTO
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

    public DefaultMarketingTemplateApiResponseQuality $quality;

    public Status4 $status;

    #[Required]
    public DefaultTemplateStructureApiData $structure;

    public ValidityPeriodApiData $validityPeriod;
}
