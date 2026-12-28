<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\GenericSessionStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GenericSession extends DTO
{
    public string $applicationType;

    public string $cancelUrl;

    public string $createdAt;

    public string $id;

    #[Required]
    public LocationInfo $locationInfo;

    public string $partnerReference;

    public bool $retainData;

    #[Required]
    public string $scenarioName;

    public GenericSessionStatus $status;

    public string $successUrl;

    public string $validUntil;

    #[Required]
    public WebhookInfo $webhook;
}
