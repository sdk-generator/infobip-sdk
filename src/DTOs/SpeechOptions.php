<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class SpeechOptions extends DTO
{
    public Strings $keyPhrases;

    #[Required]
    public string $language;

    #[Format('int32'), Range(min: 1, max: 5)]
    public int $maxSilence;
}
