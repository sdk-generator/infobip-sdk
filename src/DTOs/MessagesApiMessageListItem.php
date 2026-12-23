<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageListItem extends DTO
{
    public string $description;

    public string $id;

    #[Pattern('')]
    public string $imageUrl;

    #[Required, Length(min: 1)]
    public string $text;
}
