<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushApiGender, VoiceName};
use \SDKRuntime\Models\DTO;

final class N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779ePublicVoicePreferences extends DTO
{
    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushApiGender $voiceGender;

    public VoiceName $voiceName;
}
