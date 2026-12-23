<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866ConditionType;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866WaitingStrategyApiResponse extends DTO
{
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithPeriodicCollectApiModel $announcementMessage;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileOrTtsAudioSourceApiModel $callbackConfirmationMessage;

    public stdClass $condition;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866ConditionType $conditionType;

    public string $createdAt;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileOrTtsAudioSourceApiModel $greetingMessage;

    public string $id;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866DurationApiModel $maximumWaitTime;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileOrTtsAudioSourceApiModel $maximumWaitTimeMessage;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileAudioSourceApiModel $musicOnHold;

    public string $name;

    public string $updatedAt;
}
