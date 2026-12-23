<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215NonMsisdnMessageFailoverOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215DeliveryTimeWindow $deliveryTimeWindow;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215Platform $platform;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215NonMsisdnSmsFailover $smsFailover;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215ValidityPeriod $validityPeriod;
}
