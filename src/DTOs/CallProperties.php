<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ForwardingInfoArray;
use \SDKRuntime\Models\DTO;

final class CallProperties extends DTO
{
    public string $apiBaseUrl;

    public Call $call;

    public ForwardingInfoArray $forwardedFrom;

    public string $resolvedCnam;

    public string $sender;
}
