<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Request\Headers;

final class XContentIdXMediaTypeXValidityPeriodMinutesHeaders8fab959f extends Headers
{
    #[Wire('X-Content-Id'), Required, Length(min: 1, max: 255)]
    public string $XContentId;

    #[Wire('X-Media-Type'), Required]
    public string $XMediaType;

    #[Wire('X-Validity-Period-Minutes')]
    public int $XValidityPeriodMinutes;
}
