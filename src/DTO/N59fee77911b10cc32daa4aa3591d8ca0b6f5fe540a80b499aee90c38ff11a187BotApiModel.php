<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187MessageChannel,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187MessagePersistencePolicy
};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotApiModel extends DTO
{
    #[Required]
    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187MessageChannel $channel;

    #[Required, Length(min: 0, max: 255)]
    public string $destination;

    #[Required, Length(min: 0, max: 255)]
    public string $displayName;

    public bool $enabled;

    #[ResponseOnly]
    public string $id;

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187MessagePersistencePolicy $messagePersistencePolicy;

    #[Range(min: 60, max: 86400)]
    public int $sessionTimeoutInSec;

    public StringMap $webhookEventHeaders;

    #[Pattern(''), Length(min: 0, max: 2000)]
    public string $webhookEventUrl;

    public StringMap $webhookHeaders;

    #[Pattern(''), Length(min: 0, max: 2000)]
    public string $webhookUrl;
}
