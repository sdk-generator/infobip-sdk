<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Gender, PublicVoicePreferencesVoiceName};
use \SDKRuntime\Models\DTO;

final class PublicVoicePreferences extends DTO
{
    public Gender $voiceGender;

    public PublicVoicePreferencesVoiceName $voiceName;
}
