<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMoEventFormItemArray;
use \InfobipSDK\Enums\MessagesApiMoEventFormSelectionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventFormSelection extends DTO
{
    #[Required]
    public MessagesApiMoEventFormItemArray $items;

    #[Required]
    public string $pageIdentifier;

    #[Required]
    public string $text;

    #[Required]
    public MessagesApiMoEventFormSelectionType $type;
}
