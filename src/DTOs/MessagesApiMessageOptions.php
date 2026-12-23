<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{MessagesApiTrafficType, TransliterationCode};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOptions extends DTO
{
    public bool $adaptationMode;

    public string $campaignReferenceId;

    #[Length(min: 1, max: 100)]
    public string $correlationData;

    public DeliveryTimeWindow15 $deliveryTimeWindow;

    public Platform $platform;

    public bool $primaryDevice;

    public RegionalOptions11 $regional;

    public bool $sessionRate;

    public MessagesApiTrafficType $trafficType;

    public TransliterationCode $transliteration;

    public ValidityPeriod3 $validityPeriod;
}
