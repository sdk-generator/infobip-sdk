<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Subscription extends DTO
{
    public Profile2 $profile;

    public string $subscriptionId;
}
