<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormInputType,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormPageKeyboard,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormPageTextContentType
};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormPageOptions extends DTO
{
    public string $hintText;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormInputType $inputType;

    public bool $isRequired;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormPageKeyboard $keyboardType;

    public string $labelText;

    #[Format('int32'), Range(min: 0)]
    public int $maximumCharacterCount;

    public string $placeholder;

    public string $prefixText;

    public string $regex;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageInputFormPageTextContentType $textContentType;
}
