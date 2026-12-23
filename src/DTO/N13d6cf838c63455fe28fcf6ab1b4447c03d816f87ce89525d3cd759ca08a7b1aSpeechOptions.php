<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aSpeechOptions extends DTO
{
    public Strings $keyPhrases;

    #[Required]
    public string $language;

    #[Format('int32'), Range(min: 1, max: 5)]
    public int $maxSilence;
}
