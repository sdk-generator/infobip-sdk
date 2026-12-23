<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LogLineOaOutboundContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['AUDIO' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundAudioContent::class, 'FLEX' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundFlexContent::class, 'IMAGE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundImageContent::class, 'IMAGEMAP' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundImagemapContent::class, 'LOCATION' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundLocationContent::class, 'MULTIPART' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundMultipartContent::class, 'STICKER' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundStickerContent::class, 'TEMPLATE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundTemplateContent::class, 'TEXT' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundTextContent::class, 'VIDEO' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundVideoContent::class])]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundAudioContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundFlexContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundImageContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundImagemapContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundLocationContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundMultipartContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundStickerContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundTemplateContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundTextContent|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundVideoContent $content;

    public string $destination;

    public string $doneAt;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageError $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Platform $platform;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageStatus $status;
}
