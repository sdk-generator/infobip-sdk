<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealOutcome;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageResult extends DTO
{
    public string $failureMessage;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageMetadata $metadata;

    #[Required]
    public string $requestId;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataResponse $response;

    #[Required]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealOutcome $status;
}
