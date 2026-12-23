<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630TransliterationCode,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTrafficType
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageOptions extends DTO
{
    public bool $adaptationMode;

    public string $campaignReferenceId;

    #[Length(min: 1, max: 100)]
    public string $correlationData;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fDeliveryTimeWindow $deliveryTimeWindow;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fPlatform $platform;

    public bool $primaryDevice;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fRegionalOptions $regional;

    public bool $sessionRate;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTrafficType $trafficType;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630TransliterationCode $transliteration;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fValidityPeriod $validityPeriod;
}
