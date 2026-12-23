<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    MessagesApiMessageInputFormInputType, MessagesApiMessageInputFormPageKeyboard,
    MessagesApiMessageInputFormPageTextContentType
};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageInputFormPageOptions extends DTO
{
    public string $hintText;

    public MessagesApiMessageInputFormInputType $inputType;

    public bool $isRequired;

    public MessagesApiMessageInputFormPageKeyboard $keyboardType;

    public string $labelText;

    #[Format('int32'), Range(min: 0)]
    public int $maximumCharacterCount;

    public string $placeholder;

    public string $prefixText;

    public string $regex;

    public MessagesApiMessageInputFormPageTextContentType $textContentType;
}
