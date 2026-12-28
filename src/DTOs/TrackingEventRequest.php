<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TrackingEventRequest extends DTO
{
    public bool $clicks;

    public bool $open;

    public bool $unsubscribe;
}
