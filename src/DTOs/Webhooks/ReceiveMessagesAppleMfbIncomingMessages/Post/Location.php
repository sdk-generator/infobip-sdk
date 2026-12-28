<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post;

use \InfobipSDK\DTOs\{Altitude, Position, Radius};
use \SDKRuntime\Models\DTO;

final class Location extends DTO
{
    public Altitude $altitude;

    public Position $position;

    public Radius $radius;
}
