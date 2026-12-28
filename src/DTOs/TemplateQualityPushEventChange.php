<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{NewTemplateQuality, PreviousTemplateQuality, TemplateCategoryPushEventChangeType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateQualityPushEventChange extends DTO
{
    #[Required]
    public TemplateCategoryPushEventChangeType $type;

    #[Required]
    public NewTemplateQuality $newQualityScore;

    #[Required]
    public PreviousTemplateQuality $previousQualityScore;
}
