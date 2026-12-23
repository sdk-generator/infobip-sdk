<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealOutcome,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealStatus
};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealPreview extends DTO
{
    public string $appealId;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealOutcome $outcome;

    public string $rejectionReason;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealStatus $status;

    public string $submittedAt;
}
