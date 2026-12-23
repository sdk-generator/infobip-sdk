<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0WebhookNotificationType,
    Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0WebhookScope
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0HighDomainBounceBlockEvent extends DTO
{
    #[Required]
    public Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0WebhookNotificationType $type;

    public string $accountKey;

    public float $blockThreshold;

    public float $bounceRate;

    public string $domain;

    public Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0WebhookScope $scope;
}
