<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallPropertiesForwardedFrom;
use \SDKRuntime\Models\DTO;

final class CallProperties extends DTO
{
    public string $apiBaseUrl;

    public Call $call;

    public CallPropertiesForwardedFrom $forwardedFrom;

    public string $resolvedCnam;

    public string $sender;
}
