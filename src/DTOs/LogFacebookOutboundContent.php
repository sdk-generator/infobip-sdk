<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogFacebookOutboundContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['AUDIO' => FacebookOutboundAudioContent::class, 'COMMENT' => FacebookOutboundCommentContent::class, 'DOCUMENT' => FacebookOutboundDocumentContent::class, 'IMAGE' => FacebookOutboundImageContent::class, 'LOCATION' => FacebookOutboundLocationContent::class, 'MARKETING_MESSAGE' => FacebookOutboundMarketingMessageContent::class, 'OPT_IN_FOLLOWUP' => FacebookOutboundOptInFollowupContent::class, 'POST' => FacebookOutboundPostContent::class, 'SENDER_ACTION' => FacebookOutboundSenderActionContent::class, 'TEMPLATE' => FacebookOutboundTemplateContent::class, 'TEXT' => FacebookOutboundTextContent::class, 'UTILITY' => FacebookOutboundUtilityMessageContent::class, 'VIDEO' => FacebookOutboundVideoContent::class])]
    public FacebookOutboundAudioContent|FacebookOutboundCommentContent|FacebookOutboundDocumentContent|FacebookOutboundImageContent|FacebookOutboundLocationContent|FacebookOutboundMarketingMessageContent|FacebookOutboundOptInFollowupContent|FacebookOutboundPostContent|FacebookOutboundSenderActionContent|FacebookOutboundTemplateContent|FacebookOutboundTextContent|FacebookOutboundUtilityMessageContent|FacebookOutboundVideoContent $content;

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
