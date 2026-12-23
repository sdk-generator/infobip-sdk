<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormInputType,
    N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14KeyboardType,
    N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14TextContentType
};
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14InputPageOptions extends DTO
{
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14TextContentType $appleTextContentType;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormInputType $inputType;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14KeyboardType $keyboardType;

    #[Length(min: 0, max: 200)]
    public string $labelText;

    #[Format('int32'), Range(min: 0)]
    public int $maximumCharacterCount;

    #[Length(min: 0, max: 200)]
    public string $placeholder;

    #[Length(min: 0, max: 200)]
    public string $prefixText;

    public string $regex;

    public bool $required;
}
