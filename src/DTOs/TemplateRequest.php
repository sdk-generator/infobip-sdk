<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Language2, TemplateRequestCategory};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TemplateRequest extends DTO
{
    #[Required, Length(min: 1)]
    public TemplateRequestCategory $category;

    #[Required]
    public Language2 $language;

    #[Required, Pattern('^[a-z0-9_]{1,512}$'), Length(min: 1)]
    public string $name;

    #[Required]
    public V1TemplateStructureApiData $structure;
}
