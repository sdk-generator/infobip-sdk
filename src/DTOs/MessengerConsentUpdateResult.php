<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ConsentEvent;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessengerConsentUpdateResult extends DTO
{
    #[Required]
    public string $channel;

    #[Required]
    public MessengerConsentChannelData $channelData;

    #[Required]
    public string $createdAt;

    #[Required]
    public ConsentEvent $event;

    #[Required]
    public string $from;

    #[Required]
    public string $sender;
}
