<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogLineOaOutboundContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['AUDIO' => LineOaOutboundAudioContent::class, 'FLEX' => LineOaOutboundFlexContent::class, 'IMAGE' => LineOaOutboundImageContent::class, 'IMAGEMAP' => LineOaOutboundImagemapContent::class, 'LOCATION' => LineOaOutboundLocationContent::class, 'MULTIPART' => LineOaOutboundMultipartContent::class, 'STICKER' => LineOaOutboundStickerContent::class, 'TEMPLATE' => LineOaOutboundTemplateContent::class, 'TEXT' => LineOaOutboundTextContent::class, 'VIDEO' => LineOaOutboundVideoContent::class])]
    public LineOaOutboundAudioContent|LineOaOutboundFlexContent|LineOaOutboundImageContent|LineOaOutboundImagemapContent|LineOaOutboundLocationContent|LineOaOutboundMultipartContent|LineOaOutboundStickerContent|LineOaOutboundTemplateContent|LineOaOutboundTextContent|LineOaOutboundVideoContent $content;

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
