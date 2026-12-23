<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryTimeWindowDays;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryTimeWindow extends DTO
{
    #[Required]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryTimeWindowDays $days;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryTime $from;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryTime $to;
}
