<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaNewTemplateCategory, Type18};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateCategoryPushEventChange extends DTO
{
    #[Required]
    public Type18 $type;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaNewTemplateCategory $newCategory;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaNewTemplateCategory $previousCategory;
}
