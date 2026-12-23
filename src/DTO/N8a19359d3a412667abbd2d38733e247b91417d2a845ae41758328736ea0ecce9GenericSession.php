<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Status2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9GenericSession extends DTO
{
    public string $applicationType;

    public string $cancelUrl;

    public string $createdAt;

    public string $id;

    #[Required]
    public N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9LocationInfo $locationInfo;

    public string $partnerReference;

    public bool $retainData;

    #[Required]
    public string $scenarioName;

    public Status2 $status;

    public string $successUrl;

    public string $validUntil;

    #[Required]
    public N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9WebhookInfo $webhook;
}
