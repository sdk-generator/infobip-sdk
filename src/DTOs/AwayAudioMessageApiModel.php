<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AwayAudioMessageApiModelCollectables;
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class AwayAudioMessageApiModel extends DTO
{
    #[Required]
    public OptionWithFileOrTtsAudioSourceApiModel $audioSource;

    public DurationApiModel $collectDuration;

    public AwayAudioMessageApiModelCollectables $collectables;

    #[ResponseOnly]
    public string $id;

    #[ResponseOnly]
    public string $workingHoursConfigId;
}
