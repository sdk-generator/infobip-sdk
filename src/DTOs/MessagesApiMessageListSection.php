<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageListSectionItems;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageListSection extends DTO
{
    #[Required, Items(min: 1)]
    public MessagesApiMessageListSectionItems $items;

    public bool $multipleSelection;

    #[Required, Length(min: 1)]
    public string $sectionTitle;
}
