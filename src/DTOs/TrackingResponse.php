<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TrackingResponse extends DTO
{
    public bool $clicks;

    public bool $opens;

    public bool $unsubscribe;
}
