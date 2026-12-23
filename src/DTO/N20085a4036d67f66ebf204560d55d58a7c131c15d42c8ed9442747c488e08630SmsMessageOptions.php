<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630DeliveryTimeWindow $deliveryTimeWindow;

    public bool $flash;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Platform $platform;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630RegionalOptions $regional;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630ValidityPeriod $validityPeriod;
}
