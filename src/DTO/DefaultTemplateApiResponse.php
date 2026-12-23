<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ApiRisk, EditSubCategory, Language2, NewTemplateCategory, Status};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DefaultTemplateApiResponse extends DTO
{
    public int $businessAccountId;

    public NewTemplateCategory $category;

    public string $createdAt;

    public string $id;

    public Language2 $language;

    public string $lastUpdatedAt;

    public string $libraryTemplateName;

    public string $name;

    public Platform $platform;

    public ApiRisk $quality;

    public Status $status;

    #[Required]
    public DefaultTemplateStructureApiData $structure;

    public ValidityPeriodApiData $validityPeriod;

    public EditSubCategory $subCategory;
}
