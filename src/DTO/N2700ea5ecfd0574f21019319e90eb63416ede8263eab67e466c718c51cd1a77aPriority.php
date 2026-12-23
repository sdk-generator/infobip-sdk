<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPriorityType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPriority extends DTO
{
    #[Format('int32')]
    public int $dailySubmitLimit;

    public string $priorityId;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPriorityType $priorityType;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPriorityTimeData $reviewTime;
}
