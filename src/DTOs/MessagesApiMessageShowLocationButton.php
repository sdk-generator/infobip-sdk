<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageButtonType;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageShowLocationButton extends DTO
{
    #[Required]
    public MessagesApiMessageButtonType $type;

    #[Required, Range(min: -90, max: 90)]
    public float $latitude;

    #[Required, Range(min: -180, max: 180)]
    public float $longitude;

    #[Length(min: 0, max: 1000)]
    public string $name;

    public string $postbackData;

    #[Required, Length(min: 1)]
    public string $text;
}
