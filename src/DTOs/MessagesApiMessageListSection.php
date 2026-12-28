<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageListItemArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageListSection extends DTO
{
    #[Required, Length(min: 1)]
    public MessagesApiMessageListItemArray $items;

    public bool $multipleSelection;

    #[Required, Length(min: 1)]
    public string $sectionTitle;
}
