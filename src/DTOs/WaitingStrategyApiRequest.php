<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\ConditionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WaitingStrategyApiRequest extends DTO
{
    public OptionWithPeriodicCollectApiModel $announcementMessage;

    #[Required]
    public stdClass $condition;

    #[Required]
    public ConditionType $conditionType;

    public OptionWithFileOrTtsAudioSourceApiModel $greetingMessage;

    #[Required]
    public DurationApiModel $maximumWaitTime;

    public OptionWithFileOrTtsAudioSourceApiModel $maximumWaitTimeMessage;

    public OptionWithFileAudioSourceApiModel $musicOnHold;

    #[Length(min: 1, max: 128)]
    public string $name;
}
