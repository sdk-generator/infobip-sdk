<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{MessageChannel, MessagePersistencePolicy};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class BotApiModel extends DTO
{
    #[Required]
    public MessageChannel $channel;

    #[Required, Length(min: 0, max: 255)]
    public string $destination;

    #[Required, Length(min: 0, max: 255)]
    public string $displayName;

    public bool $enabled;

    #[ResponseOnly]
    public string $id;

    public MessagePersistencePolicy $messagePersistencePolicy;

    #[Range(min: 60, max: 86400)]
    public int $sessionTimeoutInSec;

    public StringMap $webhookEventHeaders;

    #[Pattern(''), Length(min: 0, max: 2000)]
    public string $webhookEventUrl;

    public StringMap $webhookHeaders;

    #[Pattern(''), Length(min: 0, max: 2000)]
    public string $webhookUrl;
}
