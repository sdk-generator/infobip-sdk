<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866ConditionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiRequest extends DTO
{
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithPeriodicCollectApiModel $announcementMessage;

    #[Required]
    public stdClass $condition;

    #[Required]
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866ConditionType $conditionType;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileOrTtsAudioSourceApiModel $greetingMessage;

    #[Required]
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866DurationApiModel $maximumWaitTime;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileOrTtsAudioSourceApiModel $maximumWaitTimeMessage;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileAudioSourceApiModel $musicOnHold;

    #[Length(min: 1, max: 128)]
    public string $name;
}
