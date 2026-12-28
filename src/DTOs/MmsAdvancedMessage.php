<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsAdvancedMessage\{Destinations, MessageSegments};
use \InfobipSDK\DTOs\Mms\Resource1\Advanced\Post\{DeliveryTimeWindow, Regional};
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class MmsAdvancedMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $applicationId;

    #[RequestOnly, Length(min: 0, max: 4000)]
    public string $callbackData;

    #[RequestOnly]
    public DeliveryTimeWindow $deliveryTimeWindow;

    #[RequestOnly, Required, Length(min: 1)]
    public Destinations $destinations;

    #[RequestOnly, Length(min: 0, max: 255)]
    public string $entityId;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public bool $intermediateReport;

    #[RequestOnly, Required]
    public MessageSegments $messageSegments;

    #[RequestOnly]
    public string $notifyUrl;

    public Regional $regional;

    #[RequestOnly]
    public string $sendAt;

    #[Length(min: 0, max: 66)]
    public string $title;

    #[RequestOnly]
    public int $validityPeriod;
}
