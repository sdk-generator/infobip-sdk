<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogKakaoAlimOutboundContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['TEMPLATE' => KakaoAlimOutboundTemplateContent::class])]
    public KakaoAlimOutboundTemplateContent $content;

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
