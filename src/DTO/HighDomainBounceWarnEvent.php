<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{WebhookNotificationType, WebhookScope};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class HighDomainBounceWarnEvent extends DTO
{
    #[Required]
    public WebhookNotificationType $type;

    public string $accountKey;

    public float $bounceRate;

    public string $domain;

    public WebhookScope $scope;

    public float $warnThreshold;
}
