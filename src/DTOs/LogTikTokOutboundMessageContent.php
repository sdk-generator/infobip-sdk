<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogTikTokOutboundMessageContent extends DTO
{
    public string $bulkId;

    public string $campaignReferenceId;

    #[Discriminator('type', ['IMAGE' => TikTokOutboundImageContent::class, 'SHARE_POST' => TikTokOutboundSharePostContent::class, 'TEXT' => TikTokOutboundTextContent::class])]
    public TikTokOutboundImageContent|TikTokOutboundSharePostContent|TikTokOutboundTextContent $content;

    public string $destination;

    public string $doneAt;

    public MessageError $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Platform $platform;

    public MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public MessageStatus $status;
}
