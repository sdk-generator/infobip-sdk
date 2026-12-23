<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcNotifyRequest extends DTO
{
    public string $notifyContentType;

    public string $notifyUrl;

    #[Required, Items(min: 1)]
    public Strings $to;
}
