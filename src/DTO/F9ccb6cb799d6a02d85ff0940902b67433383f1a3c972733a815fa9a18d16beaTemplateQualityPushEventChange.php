<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk, Type18};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateQualityPushEventChange extends DTO
{
    #[Required]
    public Type18 $type;

    public N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk $newQualityScore;

    public N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk $previousQualityScore;
}
