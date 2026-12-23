<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Wire};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageTextHeader extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'TEXT';

    #[Length(min: 1)]
    public string $text;
}
