<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Language3;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class DialogSayRequest extends DTO
{
    #[Required]
    public Language3 $language;

    #[Format('int32')]
    public int $loopCount;

    public PublicVoicePreferences $preferences;

    public float $speechRate;

    #[Required]
    public string $text;
}
