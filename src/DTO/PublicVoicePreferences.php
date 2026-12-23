<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{PushApiGender, VoiceName};
use \SDKRuntime\Models\DTO;

final class PublicVoicePreferences extends DTO
{
    public PushApiGender $voiceGender;

    public VoiceName $voiceName;
}
