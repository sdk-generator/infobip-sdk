<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallPropertiesForwardedFrom;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallProperties extends DTO
{
    public string $apiBaseUrl;

    public N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall $call;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallPropertiesForwardedFrom $forwardedFrom;

    public string $resolvedCnam;

    public string $sender;
}
