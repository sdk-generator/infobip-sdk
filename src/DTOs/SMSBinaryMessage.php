<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SMSBinaryMessageDestinations;
use \SDKRuntime\Attributes\{Items, Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class SMSBinaryMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 66)]
    public string $applicationId;

    public BinaryContent $binary;

    #[RequestOnly, Length(min: 0, max: 4000)]
    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    #[RequestOnly]
    public DeliveryTimeWindow14 $deliveryTimeWindow;

    #[RequestOnly, Required, Items(min: 1)]
    public SMSBinaryMessageDestinations $destinations;

    #[RequestOnly, Length(min: 0, max: 66)]
    public string $entityId;

    #[RequestOnly]
    public bool $flash;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public bool $intermediateReport;

    #[RequestOnly]
    public string $notifyContentType;

    #[RequestOnly]
    public string $notifyUrl;

    public RegionalOptions10 $regional;

    #[RequestOnly]
    public string $sendAt;

    #[RequestOnly]
    public int $validityPeriod;
}
