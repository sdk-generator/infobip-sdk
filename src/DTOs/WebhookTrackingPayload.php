<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveEmailTrackingReports\Post\RecipientInfo;
use \SDKRuntime\Models\DTO;

final class WebhookTrackingPayload extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $domain;

    public string $entityId;

    public string $eventId;

    public GeoLocationInfo $geoLocationInfo;

    public string $messageId;

    public string $notificationType;

    public string $recipient;

    public RecipientInfo $recipientInfo;

    public float $sendDateTime;

    public string $url;
}
