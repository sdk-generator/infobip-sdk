<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9VerificationSessionRequest extends DTO
{
    public stdClass $biometricData;

    public string $cancelUrl;

    #[Required]
    public N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9LocationInfo $locationInfo;

    public string $partnerReference;

    public bool $retainData;

    #[Required]
    public string $scenarioName;

    public string $successUrl;

    #[Required]
    public N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9WebhookInfo $webhook;
}
