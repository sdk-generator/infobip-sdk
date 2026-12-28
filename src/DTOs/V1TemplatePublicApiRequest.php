<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\V1TemplatePublicApiRequestCategory;
use \InfobipSDK\Enums\TemplateUpdatePushEvent\Language;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class V1TemplatePublicApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public V1TemplatePublicApiRequestCategory $category;

    #[Required]
    public Language $language;

    #[Required, Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $name;

    #[Required]
    public V1TemplateStructureApiData $structure;
}
