<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OptionWithPeriodicCollectApiModelCollectables;
use \InfobipSDK\Enums\AudioSourceTypeApiModel;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class OptionWithPeriodicCollectApiModel extends DTO
{
    #[Wire('Audio source type')]
    public AudioSourceTypeApiModel $AudioSourceType;

    public DurationApiModel $collectDuration;

    public OptionWithPeriodicCollectApiModelCollectables $collectables;

    public bool $enabled;

    public FileAudioSourceApiModel $fileAudioSource;

    public DurationApiModel $repeatInterval;

    public TtsAudioSourceApiModel $ttsAudioSource;
}
