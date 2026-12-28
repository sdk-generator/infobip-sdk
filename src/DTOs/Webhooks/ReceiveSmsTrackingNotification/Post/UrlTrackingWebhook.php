<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveSmsTrackingNotification\Post;

use \InfobipSDK\DTOs\{GeoLocationInfoWrapper, RecipientInfo};
use \SDKRuntime\Models\DTO;

final class UrlTrackingWebhook extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public string $callbackData;

    public string $entityId;

    public GeoLocationInfoWrapper $geoLocationInfo;

    public string $messageId;

    public string $notificationType;

    public string $recipient;

    public RecipientInfo $recipientInfo;

    public int $sendDateTime;

    public string $url;
}
