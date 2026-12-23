<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    LineOaOutboundAudioContent, LineOaOutboundFlexContent, LineOaOutboundImageContent, LineOaOutboundImagemapContent,
    LineOaOutboundLocationContent, LineOaOutboundStickerContent, LineOaOutboundTemplateContent,
    LineOaOutboundTextContent, LineOaOutboundVideoContent
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class LineOaOutboundMultipartContentParts extends TypedCollection
{
    #[Discriminator('type', ['AUDIO' => LineOaOutboundAudioContent::class, 'FLEX' => LineOaOutboundFlexContent::class, 'IMAGE' => LineOaOutboundImageContent::class, 'IMAGEMAP' => LineOaOutboundImagemapContent::class, 'LOCATION' => LineOaOutboundLocationContent::class, 'STICKER' => LineOaOutboundStickerContent::class, 'TEMPLATE' => LineOaOutboundTemplateContent::class, 'TEXT' => LineOaOutboundTextContent::class, 'VIDEO' => LineOaOutboundVideoContent::class])]
    protected LineOaOutboundTextContent|LineOaOutboundImageContent|LineOaOutboundLocationContent|LineOaOutboundVideoContent|LineOaOutboundAudioContent|LineOaOutboundStickerContent|LineOaOutboundImagemapContent|LineOaOutboundTemplateContent|LineOaOutboundFlexContent $type;
}
