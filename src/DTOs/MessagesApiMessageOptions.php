<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MessagesApi\Resource1\Events\Post\{DeliveryTimeWindow, ValidityPeriod};
use \InfobipSDK\DTOs\MessagesApi\Resource1\Messages\Post\RegionalOptions;
use \InfobipSDK\Enums\{MessagesApiTrafficType, TransliterationCode};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOptions extends DTO
{
    public bool $adaptationMode;

    public string $campaignReferenceId;

    #[Length(min: 1, max: 100)]
    public string $correlationData;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public bool $primaryDevice;

    public RegionalOptions $regional;

    public bool $sessionRate;

    public MessagesApiTrafficType $trafficType;

    public TransliterationCode $transliteration;

    public ValidityPeriod $validityPeriod;
}
