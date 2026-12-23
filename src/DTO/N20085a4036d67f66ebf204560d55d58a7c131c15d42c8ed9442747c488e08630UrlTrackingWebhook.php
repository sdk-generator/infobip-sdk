<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630UrlTrackingWebhook extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public string $callbackData;

    public string $entityId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630GeoLocationInfoWrapper $geoLocationInfo;

    public string $messageId;

    public string $notificationType;

    public string $recipient;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630RecipientInfo $recipientInfo;

    public int $sendDateTime;

    public string $url;
}
