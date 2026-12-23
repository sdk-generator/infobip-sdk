<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogRcsOutboundMessageContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['CARD' => RcsOutboundCardContent::class, 'CAROUSEL' => RcsOutboundCarouselContent::class, 'FILE' => RcsOutboundFileContent::class, 'PROVIDER_TEMPLATE' => RcsOutboundProviderTemplateContent::class, 'TEXT' => RcsOutboundTextContent::class])]
    public RcsOutboundCardContent|RcsOutboundCarouselContent|RcsOutboundFileContent|RcsOutboundProviderTemplateContent|RcsOutboundTextContent $content;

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
