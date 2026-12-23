<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bUrlTrackingWebhook extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public string $callbackData;

    public string $entityId;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bGeoLocationInfoWrapper $geoLocationInfo;

    public string $messageId;

    public string $notificationType;

    public string $recipient;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bRecipientInfo $recipientInfo;

    public int $sendDateTime;

    public string $url;
}
