<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Language;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N4811a3a9108d5f90b8934012403f954f20270c436bdecbc318a80214cf54fc02ConferenceSayRequest extends DTO
{
    #[Required]
    public Language $language;

    #[Format('int32')]
    public int $loopCount;

    public N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779ePublicVoicePreferences $preferences;

    #[Range(min: 0.5, max: 2)]
    public float $speechRate;

    #[Required]
    public string $text;
}
