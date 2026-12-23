<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageTimePickerEventTimeslots;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageTimePickerEvent extends DTO
{
    #[Pattern('')]
    public string $imageUrl;

    public MessagesApiMessageTimePickerLocation $location;

    #[Required, Items(min: 1)]
    public MessagesApiMessageTimePickerEventTimeslots $timeslots;

    #[Required, Length(min: 1)]
    public string $title;
}
