<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{NewTemplateCategory, PreviousTemplateCategory, Type28};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateCategoryPushEventChange extends DTO
{
    #[Required]
    public Type28 $type;

    public NewTemplateCategory $newCategory;

    public PreviousTemplateCategory $previousCategory;
}
