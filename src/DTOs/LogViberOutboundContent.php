<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogViberOutboundContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['CAROUSEL' => ViberOutboundCarouselContent::class, 'FILE' => ViberOutboundFileContent::class, 'IMAGE' => ViberOutboundImageContent::class, 'QUICK_REPLY' => ViberOutboundQuickReplyContent::class, 'TEMPLATE' => ViberOutboundTransactionalTemplateContent::class, 'TEXT' => ViberOutboundTextContent::class, 'VIDEO' => ViberOutboundVideoContent::class])]
    public ViberOutboundCarouselContent|ViberOutboundFileContent|ViberOutboundImageContent|ViberOutboundQuickReplyContent|ViberOutboundTextContent|ViberOutboundTransactionalTemplateContent|ViberOutboundVideoContent $content;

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
