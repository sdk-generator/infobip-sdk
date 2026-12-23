<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMoEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventLocationContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    public float $latitude;

    public float $longitude;

    public string $url;
}
