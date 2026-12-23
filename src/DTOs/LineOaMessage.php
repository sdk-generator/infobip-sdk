<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineOaMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaMessage extends DTO
{
    #[Discriminator('type', ['AUDIO' => LineOaOutboundAudioContent::class, 'FLEX' => LineOaOutboundFlexContent::class, 'IMAGE' => LineOaOutboundImageContent::class, 'IMAGEMAP' => LineOaOutboundImagemapContent::class, 'LOCATION' => LineOaOutboundLocationContent::class, 'MULTIPART' => LineOaOutboundMultipartContent::class, 'STICKER' => LineOaOutboundStickerContent::class, 'TEMPLATE' => LineOaOutboundTemplateContent::class, 'TEXT' => LineOaOutboundTextContent::class, 'VIDEO' => LineOaOutboundVideoContent::class]), Required]
    public LineOaOutboundAudioContent|LineOaOutboundFlexContent|LineOaOutboundImageContent|LineOaOutboundImagemapContent|LineOaOutboundLocationContent|LineOaOutboundMultipartContent|LineOaOutboundStickerContent|LineOaOutboundTemplateContent|LineOaOutboundTextContent|LineOaOutboundVideoContent $content;

    #[Required, Items(min: 1)]
    public LineOaMessageDestinations $destinations;

    public NonMsisdnMessageFailoverOptions3 $options;

    public LineQuickReply $quickReply;

    public string $replyToken;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks6 $webhooks;
}
