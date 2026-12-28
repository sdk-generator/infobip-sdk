<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VerificationSessionRequest extends DTO
{
    public stdClass $biometricData;

    public string $cancelUrl;

    #[Required]
    public LocationInfo $locationInfo;

    public string $partnerReference;

    public bool $retainData;

    #[Required]
    public string $scenarioName;

    public string $successUrl;

    #[Required]
    public WebhookInfo $webhook;
}
