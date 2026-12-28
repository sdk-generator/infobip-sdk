<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageAddCalendarEventButton extends DTO
{
    #[Required]
    public MessagesApiMessageButtonType $type;

    public string $description;

    #[Required]
    public string $endTime;

    public string $postbackData;

    #[Required]
    public string $startTime;

    #[Required, Length(min: 1)]
    public string $text;

    #[Required, Length(min: 1)]
    public string $title;
}
