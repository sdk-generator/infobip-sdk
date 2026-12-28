<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\DialCallback\Post;

use \InfobipSDK\DTOs\VoicePreferences;
use \SDKRuntime\Attributes\{Format, Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Say extends DTO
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

    public VoicePreferences $voicePreferences;
}
