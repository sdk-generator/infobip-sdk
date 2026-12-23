<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{NewTemplateCategory, Type20};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateCategoryPushEventChange extends DTO
{
    #[Required]
    public Type20 $type;

    public NewTemplateCategory $newCategory;

    public NewTemplateCategory $previousCategory;
}
