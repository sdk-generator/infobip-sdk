<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AudioSourceTypeApiModel;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866OptionWithFileOrTtsAudioSourceApiModel extends DTO
{
    #[Wire('Audio source type')]
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AudioSourceTypeApiModel $AudioSourceType;

    public bool $enabled;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866FileAudioSourceApiModel $fileAudioSource;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TtsAudioSourceApiModel $ttsAudioSource;
}
