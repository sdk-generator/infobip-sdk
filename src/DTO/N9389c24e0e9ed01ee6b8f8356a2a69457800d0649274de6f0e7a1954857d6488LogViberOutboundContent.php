<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488LogViberOutboundContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['CAROUSEL' => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundCarouselContent::class, 'FILE' => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundFileContent::class, 'IMAGE' => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundImageContent::class, 'QUICK_REPLY' => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundQuickReplyContent::class, 'TEMPLATE' => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundTransactionalTemplateContent::class, 'TEXT' => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundTextContent::class, 'VIDEO' => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundVideoContent::class])]
    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundCarouselContent|N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundFileContent|N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundImageContent|N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundQuickReplyContent|N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundTextContent|N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundTransactionalTemplateContent|N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberOutboundVideoContent $content;

    public string $destination;

    public string $doneAt;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488MessageError $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488Platform $platform;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488MessageStatus $status;
}
