<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InboundSeenChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiSeenResult extends DTO
{
    #[Required]
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Required]
    public InboundSeenChannel $channel;

    public MessagesApiContact $contact;

    #[Required]
    public string $destination;

    #[Required]
    public string $event;

    #[Required]
    public string $messageId;

    public Platform $platform;

    #[Required]
    public string $seenAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $sentAt;
}
