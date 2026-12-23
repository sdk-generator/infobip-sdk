<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{KeyboardType, MessagesApiMessageInputFormInputType, TextContentType};
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class InputPageOptions extends DTO
{
    public TextContentType $appleTextContentType;

    public MessagesApiMessageInputFormInputType $inputType;

    public KeyboardType $keyboardType;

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
