<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TrackingResponse extends DTO
{
    public bool $clicks;

    public bool $opens;

    public bool $unsubscribe;
}
