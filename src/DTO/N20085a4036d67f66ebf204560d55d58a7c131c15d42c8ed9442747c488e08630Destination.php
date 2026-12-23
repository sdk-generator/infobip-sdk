<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Destination extends DTO
{
    #[RequestOnly]
    public string $messageId;

    #[RequestOnly, Required, Length(min: 0, max: 64)]
    public string $to;
}
