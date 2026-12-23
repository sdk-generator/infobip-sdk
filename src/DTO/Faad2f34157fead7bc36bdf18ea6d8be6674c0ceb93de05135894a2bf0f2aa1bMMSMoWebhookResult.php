<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoWebhookResultGroup,
    Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoWebhookResultMessage
};
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoWebhookResult extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $entityId;

    public string $from;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoWebhookResultGroup $group;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoWebhookResultMessage $message;

    public string $messageId;

    public string $pairedMessageId;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bPrice $price;

    public string $receivedAt;

    public string $to;

    public string $userAgent;
}
