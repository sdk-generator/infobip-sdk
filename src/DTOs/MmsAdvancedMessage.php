<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{MmsAdvancedMessageDestinations, MmsAdvancedMessageMessageSegments};
use \SDKRuntime\Attributes\{Items, Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class MmsAdvancedMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $applicationId;

    #[RequestOnly, Length(min: 0, max: 4000)]
    public string $callbackData;

    #[RequestOnly]
    public DeliveryTimeWindow22 $deliveryTimeWindow;

    #[RequestOnly, Required, Items(min: 1)]
    public MmsAdvancedMessageDestinations $destinations;

    #[RequestOnly, Length(min: 0, max: 255)]
    public string $entityId;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public bool $intermediateReport;

    #[RequestOnly, Required]
    public MmsAdvancedMessageMessageSegments $messageSegments;

    #[RequestOnly]
    public string $notifyUrl;

    public Regional2 $regional;

    #[RequestOnly]
    public string $sendAt;

    #[Length(min: 0, max: 66)]
    public string $title;

    #[RequestOnly]
    public int $validityPeriod;
}
