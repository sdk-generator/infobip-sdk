<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11PushDataCustomPayload, Strings
};
use \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11TimeUnit;
use \SDKRuntime\Attributes\{Format, RequestOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"deviceSubscriptions":{"uniqueItems":true},"personSubscriptions":{"uniqueItems":true}}}')]
final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11PushData extends DTO
{
    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11PushDataCustomPayload $customPayload;

    #[RequestOnly]
    public Strings $deviceSubscriptions;

    #[RequestOnly]
    public bool $includeNotificationsDisabledDevices;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11NotificationOptions $notificationOptions;

    #[RequestOnly]
    public Strings $personSubscriptions;

    #[RequestOnly]
    public bool $targetOnlyPrimaryDevices;

    #[RequestOnly]
    public string $text;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11TimeUnit $validityPeriodTimeUnit;
}
