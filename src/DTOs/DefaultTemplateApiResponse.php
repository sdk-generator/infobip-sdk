<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    AuthenticationTemplateApiResponseQuality, DefaultTemplateApiResponseSubCategory, WhatsAppCategory
};
use \InfobipSDK\Enums\Whatsapp\Resource1\Senders\BySender\Templates\Get\{Language, Status};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DefaultTemplateApiResponse extends DTO
{
    public int $businessAccountId;

    public WhatsAppCategory $category;

    public string $createdAt;

    public string $id;

    public Language $language;

    public string $lastUpdatedAt;

    public string $libraryTemplateName;

    public string $name;

    public Platform $platform;

    public AuthenticationTemplateApiResponseQuality $quality;

    public Status $status;

    #[Required]
    public DefaultTemplateStructureApiData $structure;

    public ValidityPeriodApiData $validityPeriod;

    public DefaultTemplateApiResponseSubCategory $subCategory;
}
