<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ApiRisk, Type20};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateQualityPushEventChange extends DTO
{
    #[Required]
    public Type20 $type;

    public ApiRisk $newQualityScore;

    public ApiRisk $previousQualityScore;
}
