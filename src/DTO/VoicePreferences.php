<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Gender;
use \SDKRuntime\Models\DTO;

final class VoicePreferences extends DTO
{
    public string $voice;

    public Gender $voiceGender;
}
