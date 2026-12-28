<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{NewTemplateCategory, PreviousTemplateCategory, TemplateCategoryPushEventChangeType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateCategoryPushEventChange extends DTO
{
    #[Required]
    public TemplateCategoryPushEventChangeType $type;

    #[Required]
    public NewTemplateCategory $newCategory;

    #[Required]
    public PreviousTemplateCategory $previousCategory;
}
