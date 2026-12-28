<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamToDestinationArray;
use \InfobipSDK\DTOs\LineOa\Resource1\Messages\Post\{NonMsisdnMessageFailoverOptions, Webhooks};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaMessage extends DTO
{
    #[Discriminator('type', ['AUDIO' => LineOaOutboundAudioContent::class, 'FLEX' => LineOaOutboundFlexContent::class, 'IMAGE' => LineOaOutboundImageContent::class, 'IMAGEMAP' => LineOaOutboundImagemapContent::class, 'LOCATION' => LineOaOutboundLocationContent::class, 'MULTIPART' => LineOaOutboundMultipartContent::class, 'STICKER' => LineOaOutboundStickerContent::class, 'TEMPLATE' => LineOaOutboundTemplateContent::class, 'TEXT' => LineOaOutboundTextContent::class, 'VIDEO' => LineOaOutboundVideoContent::class]), Required]
    public LineOaOutboundAudioContent|LineOaOutboundFlexContent|LineOaOutboundImageContent|LineOaOutboundImagemapContent|LineOaOutboundLocationContent|LineOaOutboundMultipartContent|LineOaOutboundStickerContent|LineOaOutboundTemplateContent|LineOaOutboundTextContent|LineOaOutboundVideoContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamToDestinationArray $destinations;

    public NonMsisdnMessageFailoverOptions $options;

    public LineQuickReply $quickReply;

    public string $replyToken;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks $webhooks;
}
