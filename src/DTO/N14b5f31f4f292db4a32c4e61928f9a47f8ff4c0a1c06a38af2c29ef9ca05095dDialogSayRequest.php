<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Language;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N14b5f31f4f292db4a32c4e61928f9a47f8ff4c0a1c06a38af2c29ef9ca05095dDialogSayRequest extends DTO
{
    #[Required]
    public Language $language;

    #[Format('int32')]
    public int $loopCount;

    public N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779ePublicVoicePreferences $preferences;

    public float $speechRate;

    #[Required]
    public string $text;
}
