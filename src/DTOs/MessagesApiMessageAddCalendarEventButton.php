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

    public string $endTime;

    public string $postbackData;

    public string $startTime;

    #[Length(min: 1)]
    public string $text;

    #[Length(min: 1)]
    public string $title;
}
