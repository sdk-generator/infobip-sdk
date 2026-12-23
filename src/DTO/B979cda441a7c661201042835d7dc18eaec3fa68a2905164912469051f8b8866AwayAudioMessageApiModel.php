<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AwayAudioMessageApiModelCollectables;
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AwayAudioMessageApiModel extends DTO
{
    #[Required]
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileOrTtsAudioSourceApiModel $audioSource;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866DurationApiModel $collectDuration;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AwayAudioMessageApiModelCollectables $collectables;

    #[ResponseOnly]
    public string $id;

    #[ResponseOnly]
    public string $workingHoursConfigId;
}
