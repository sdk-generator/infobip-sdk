<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\ConditionType;
use \SDKRuntime\Models\DTO;

final class WaitingStrategyApiResponse extends DTO
{
    public OptionWithPeriodicCollectApiModel $announcementMessage;

    public OptionWithFileOrTtsAudioSourceApiModel $callbackConfirmationMessage;

    public stdClass $condition;

    public ConditionType $conditionType;

    public string $createdAt;

    public OptionWithFileOrTtsAudioSourceApiModel $greetingMessage;

    public string $id;

    public DurationApiModel $maximumWaitTime;

    public OptionWithFileOrTtsAudioSourceApiModel $maximumWaitTimeMessage;

    public OptionWithFileAudioSourceApiModel $musicOnHold;

    public string $name;

    public string $updatedAt;
}
