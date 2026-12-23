<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoReportGroup,
    Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoReportMessage
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoReport extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $entityId;

    public string $from;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoReportGroup $group;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMMSMoReportMessage $message;

    public string $messageId;

    #[Format('int32')]
    public int $mmsCount;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bPrice $price;

    public string $receivedAt;

    public string $subject;

    public string $to;

    public string $userAgent;
}
