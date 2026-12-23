<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Gender, VoiceName};
use \SDKRuntime\Models\DTO;

final class PublicVoicePreferences extends DTO
{
    public Gender $voiceGender;

    public VoiceName $voiceName;
}
