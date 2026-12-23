<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CaptureSayInstruction extends DTO
{
    public string $language;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Required, Length(min: 1)]
    public string $text;

    public N49f1996e051117ce119ddfc3e07857856b24a0d3f7351242fd9c4615508a2845VoicePreferences $voicePreferences;
}
