<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\RequirementsLookup\Post;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\TrafficOrigin;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class RcsRequirementSpecsRequestApiDoc extends DTO
{
    #[Required]
    public string $countryCode;

    public Strings $excludedCarriers;

    #[Required]
    public TrafficOrigin $trafficOrigin;

    #[Wire('type')]
    public const string TYPE = 'RCS_SENDER_LAUNCH';
}
