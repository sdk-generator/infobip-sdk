<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{PushDataCustomPayload, Strings};
use \InfobipSDK\Enums\TimeUnit2;
use \SDKRuntime\Attributes\{Format, RequestOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"deviceSubscriptions":{"uniqueItems":true},"personSubscriptions":{"uniqueItems":true}}}')]
final class PushData extends DTO
{
    #[RequestOnly]
    public PushDataCustomPayload $customPayload;

    #[RequestOnly]
    public Strings $deviceSubscriptions;

    #[RequestOnly]
    public bool $includeNotificationsDisabledDevices;

    #[RequestOnly]
    public NotificationOptions $notificationOptions;

    #[RequestOnly]
    public Strings $personSubscriptions;

    #[RequestOnly]
    public bool $targetOnlyPrimaryDevices;

    #[RequestOnly]
    public string $text;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit2 $validityPeriodTimeUnit;
}
