<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{WebhookNotificationType, WebhookScope};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class HighDomainBounceBlockEvent extends DTO
{
    #[Required]
    public WebhookNotificationType $type;

    public string $accountKey;

    public float $blockThreshold;

    public float $bounceRate;

    public string $domain;

    public WebhookScope $scope;
}
