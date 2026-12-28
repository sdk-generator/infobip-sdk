<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Sms\Resource2\Binary\Advanced\Post\DestinationArray;
use \InfobipSDK\DTOs\Sms\Resource1\Preview\Post\Language;
use \InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post\{DeliveryTimeWindow, RegionalOptions};
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class SMSTextualMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 50)]
    public string $applicationId;

    #[RequestOnly, Length(min: 0, max: 4000)]
    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    #[RequestOnly]
    public DeliveryTimeWindow $deliveryTimeWindow;

    #[RequestOnly, Required, Length(min: 1)]
    public DestinationArray $destinations;

    #[RequestOnly, Length(min: 0, max: 50)]
    public string $entityId;

    #[RequestOnly]
    public bool $flash;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public bool $intermediateReport;

    public Language $language;

    #[RequestOnly]
    public string $notifyContentType;

    #[RequestOnly]
    public string $notifyUrl;

    public RegionalOptions $regional;

    #[RequestOnly]
    public string $sendAt;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public string $transliteration;

    #[RequestOnly]
    public int $validityPeriod;
}
