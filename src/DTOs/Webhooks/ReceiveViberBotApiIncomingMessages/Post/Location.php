<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveViberBotApiIncomingMessages\Post;

use \SDKRuntime\Models\DTO;

final class Location extends DTO
{
    public string $address;

    public float $latitude;

    public float $longitude;
}
