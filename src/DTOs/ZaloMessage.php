<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageDestinationArray;
use \InfobipSDK\DTOs\ZaloMessage\Webhooks;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloMessage extends DTO
{
    #[Discriminator('type', ['FILE' => ZaloOutboundFileContent::class, 'GIF' => ZaloOutboundGifContent::class, 'IMAGE' => ZaloOutboundImageContent::class, 'QUOTE_CONSULTATION' => ZaloOutboundQuoteConsultationContent::class, 'REACTION' => ZaloOutboundReactionContent::class, 'STICKER' => ZaloOutboundStickerContent::class, 'TEMPLATE' => ZaloOutboundTemplateContent::class, 'TEXT' => ZaloOutboundTextContent::class, 'USER_INFORMATION_REQUEST_FORM' => ZaloOutboundUserInformationRequestFormContent::class]), Required]
    public ZaloOutboundFileContent|ZaloOutboundGifContent|ZaloOutboundImageContent|ZaloOutboundQuoteConsultationContent|ZaloOutboundReactionContent|ZaloOutboundStickerContent|ZaloOutboundTemplateContent|ZaloOutboundTextContent|ZaloOutboundUserInformationRequestFormContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamMessageDestinationArray $destinations;

    public ZaloMessageOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks $webhooks;
}
