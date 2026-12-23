<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventClauseDtoPayloadConditions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class EventClauseDto extends DTO
{
    #[Required, Length(min: 1)]
    public string $definitionId;

    public OccurrenceConditionDto $occurrenceCondition;

    public EventClauseDtoPayloadConditions $payloadConditions;

    #[Required]
    public TimelineConditionDto $timelineCondition;
}
