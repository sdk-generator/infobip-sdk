<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Requests\Post;

use \InfobipSDK\Collections\{FilledRequirementArray, Strings};
use \InfobipSDK\DTOs\RcsSenderFeatureOptInsApiDoc;
use \InfobipSDK\DTOs\Resources\Resource1\Requests\Get\Platform;
use \InfobipSDK\Enums\TrafficOrigin;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class RcsSenderResourceOrderRequestApiDoc extends DTO
{
    #[Length(min: 0, max: 3)]
    public Strings $additionalContactEmails;

    #[Required]
    public string $countryCode;

    public Strings $excludedCarriers;

    public RcsSenderFeatureOptInsApiDoc $featureOptIns;

    public Platform $platform;

    #[Required]
    public FilledRequirementArray $requirements;

    #[Required, Length(min: 1, max: 255)]
    public string $senderName;

    #[Required]
    public TrafficOrigin $trafficOrigin;

    #[Wire('type')]
    public const string TYPE = 'RCS_SENDER_LAUNCH';
}
