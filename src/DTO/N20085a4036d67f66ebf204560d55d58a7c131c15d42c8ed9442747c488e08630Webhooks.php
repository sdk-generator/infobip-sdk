<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Webhooks extends DTO
{
    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public string $contentType;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630MessageDeliveryReporting $delivery;
}
