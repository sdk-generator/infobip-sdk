<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageLocationBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Length(min: 0, max: 1000)]
    public string $address;

    #[Range(min: -90, max: 90)]
    public float $latitude;

    #[Range(min: -180, max: 180)]
    public float $longitude;

    #[Length(min: 0, max: 1000)]
    public string $name;
}
