<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiMessageButtonType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageDialPhoneButton extends DTO
{
    #[Required]
    public MessagesApiMessageButtonType $type;

    #[Pattern('^\\+?[0-9]\\d{1,14}$'), Length(min: 1)]
    public string $phoneNumber;

    public string $postbackData;

    #[Length(min: 1)]
    public string $text;
}
