<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DialogSayRequestLanguage;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class DialogSayRequest extends DTO
{
    #[Required]
    public DialogSayRequestLanguage $language;

    #[Format('int32')]
    public int $loopCount;

    public PublicVoicePreferences $preferences;

    public float $speechRate;

    #[Required]
    public string $text;
}
