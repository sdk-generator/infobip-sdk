<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{NewTemplateQuality, PreviousTemplateQuality, Type28};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateQualityPushEventChange extends DTO
{
    #[Required]
    public Type28 $type;

    public NewTemplateQuality $newQualityScore;

    public PreviousTemplateQuality $previousQualityScore;
}
