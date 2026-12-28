<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageTimePickerTimeslotArray;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageTimePickerEvent extends DTO
{
    #[Pattern('')]
    public string $imageUrl;

    public MessagesApiMessageTimePickerLocation $location;

    #[Required, Length(min: 1)]
    public MessagesApiMessageTimePickerTimeslotArray $timeslots;

    #[Required, Length(min: 1)]
    public string $title;
}
