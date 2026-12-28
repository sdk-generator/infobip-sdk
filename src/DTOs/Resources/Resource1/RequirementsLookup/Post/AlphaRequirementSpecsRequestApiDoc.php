<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\RequirementsLookup\Post;

use \InfobipSDK\DTOs\AlphaRequirementSpecsFeatureOptInsApiDoc;
use \InfobipSDK\Enums\{TrafficOrigin, TrafficType};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class AlphaRequirementSpecsRequestApiDoc extends DTO
{
    #[Required]
    public string $countryCode;

    public AlphaRequirementSpecsFeatureOptInsApiDoc $featureOptIns;

    public TrafficOrigin $trafficOrigin;

    public TrafficType $trafficType;

    #[Wire('type')]
    public const string TYPE = 'ALPHANUMERIC_REGISTRATION';
}
