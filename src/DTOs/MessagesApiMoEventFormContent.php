<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMoEventFormSelectionArray;
use \InfobipSDK\Enums\MessagesApiMoEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventFormContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    public bool $isPrivate;

    #[Required]
    public MessagesApiMoEventFormSelectionArray $selections;
}
