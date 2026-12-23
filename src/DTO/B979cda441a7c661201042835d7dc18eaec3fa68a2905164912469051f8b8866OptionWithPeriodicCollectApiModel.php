<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithPeriodicCollectApiModelCollectables;
use \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AudioSourceTypeApiModel;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithPeriodicCollectApiModel extends DTO
{
    #[Wire('Audio source type')]
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AudioSourceTypeApiModel $AudioSourceType;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866DurationApiModel $collectDuration;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithPeriodicCollectApiModelCollectables $collectables;

    public bool $enabled;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866FileAudioSourceApiModel $fileAudioSource;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866DurationApiModel $repeatInterval;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TtsAudioSourceApiModel $ttsAudioSource;
}
