<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsAdvancedMessageDestinations,
    Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsAdvancedMessageMessageSegments
};
use \SDKRuntime\Attributes\{Items, Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsAdvancedMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $applicationId;

    #[RequestOnly, Length(min: 0, max: 4000)]
    public string $callbackData;

    #[RequestOnly]
    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bDeliveryTimeWindow $deliveryTimeWindow;

    #[RequestOnly, Required, Items(min: 1)]
    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsAdvancedMessageDestinations $destinations;

    #[RequestOnly, Length(min: 0, max: 255)]
    public string $entityId;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public bool $intermediateReport;

    #[RequestOnly, Required]
    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsAdvancedMessageMessageSegments $messageSegments;

    #[RequestOnly]
    public string $notifyUrl;

    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bRegional $regional;

    #[RequestOnly]
    public string $sendAt;

    #[Length(min: 0, max: 66)]
    public string $title;

    #[RequestOnly]
    public int $validityPeriod;
}
