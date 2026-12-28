<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventTimeslotArray;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class Event extends DTO
{
    #[Required, Length(min: 1)]
    public string $identifier;

    public string $imageIdentifier;

    public LocationItem $locationItem;

    #[Required, Length(min: 1)]
    public EventTimeslotArray $timeslots;

    #[Format('int32'), Range(min: -720, max: 840)]
    public int $timezoneOffset;

    #[Required, Length(min: 0, max: 200)]
    public string $title;
}
