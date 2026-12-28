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

    #[Required]
    public string $accountKey;

    #[Required]
    public float $blockThreshold;

    #[Required]
    public float $bounceRate;

    #[Required]
    public string $domain;

    #[Required]
    public WebhookScope $scope;
}
