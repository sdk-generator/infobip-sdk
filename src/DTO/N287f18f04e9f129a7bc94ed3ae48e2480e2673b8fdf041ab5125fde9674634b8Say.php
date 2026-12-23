<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Say extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'say';

    public string $language;

    #[Format('int32'), Range(min: 1)]
    public int $loopCount;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Required, Length(min: 1)]
    public string $text;

    public N49f1996e051117ce119ddfc3e07857856b24a0d3f7351242fd9c4615508a2845VoicePreferences $voicePreferences;
}
