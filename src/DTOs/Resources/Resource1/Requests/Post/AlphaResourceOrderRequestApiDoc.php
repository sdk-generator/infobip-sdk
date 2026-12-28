<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Requests\Post;

use \InfobipSDK\Collections\{FilledRequirementArray, Strings};
use \InfobipSDK\DTOs\AlphaFeatureOptInsApiDoc;
use \InfobipSDK\DTOs\Resources\Resource1\Requests\Get\Platform;
use \InfobipSDK\Enums\{TrafficOrigin, TrafficType};
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class AlphaResourceOrderRequestApiDoc extends DTO
{
    #[Length(min: 0, max: 3)]
    public Strings $additionalContactEmails;

    #[Required]
    public string $countryCode;

    public AlphaFeatureOptInsApiDoc $featureOptIns;

    public Platform $platform;

    #[Required]
    public FilledRequirementArray $requirements;

    #[Required, Length(min: 3, max: 11)]
    public string $senderName;

    public TrafficOrigin $trafficOrigin;

    public TrafficType $trafficType;

    #[Wire('type')]
    public const string TYPE = 'ALPHANUMERIC_REGISTRATION';
}
