<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{NewTemplateQuality, PreviousTemplateQuality, TemplateQualityPushEventChangeType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateQualityPushEventChange extends DTO
{
    #[Required]
    public TemplateQualityPushEventChangeType $type;

    public NewTemplateQuality $newQualityScore;

    public PreviousTemplateQuality $previousQualityScore;
}
