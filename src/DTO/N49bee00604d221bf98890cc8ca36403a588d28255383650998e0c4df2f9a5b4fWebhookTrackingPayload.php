<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N49bee00604d221bf98890cc8ca36403a588d28255383650998e0c4df2f9a5b4fWebhookTrackingPayload extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $domain;

    public string $entityId;

    public string $eventId;

    public N49bee00604d221bf98890cc8ca36403a588d28255383650998e0c4df2f9a5b4fGeoLocationInfo $geoLocationInfo;

    public string $messageId;

    public string $notificationType;

    public string $recipient;

    public N49bee00604d221bf98890cc8ca36403a588d28255383650998e0c4df2f9a5b4fRecipientInfo $recipientInfo;

    public float $sendDateTime;

    public string $url;
}
