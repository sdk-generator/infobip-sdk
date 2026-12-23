<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SMSTextualMessageDestinations;
use \SDKRuntime\Attributes\{Items, Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SMSTextualMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 50)]
    public string $applicationId;

    #[RequestOnly, Length(min: 0, max: 4000)]
    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    #[RequestOnly]
    public N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7DeliveryTimeWindow $deliveryTimeWindow;

    #[RequestOnly, Required, Items(min: 1)]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SMSTextualMessageDestinations $destinations;

    #[RequestOnly, Length(min: 0, max: 50)]
    public string $entityId;

    #[RequestOnly]
    public bool $flash;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public bool $intermediateReport;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Language $language;

    #[RequestOnly]
    public string $notifyContentType;

    #[RequestOnly]
    public string $notifyUrl;

    public N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7RegionalOptions $regional;

    #[RequestOnly]
    public string $sendAt;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public string $transliteration;

    #[RequestOnly]
    public int $validityPeriod;
}
