<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{FacebookMessageDestinations, FacebookMessageQuickReplies};
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class FacebookMessage extends DTO
{
    #[Discriminator('type', ['AUDIO' => FacebookOutboundAudioContent::class, 'COMMENT' => FacebookOutboundCommentContent::class, 'DOCUMENT' => FacebookOutboundDocumentContent::class, 'IMAGE' => FacebookOutboundImageContent::class, 'LOCATION' => FacebookOutboundLocationContent::class, 'MARKETING_MESSAGE' => FacebookOutboundMarketingMessageContent::class, 'OPT_IN_FOLLOWUP' => FacebookOutboundOptInFollowupContent::class, 'POST' => FacebookOutboundPostContent::class, 'SENDER_ACTION' => FacebookOutboundSenderActionContent::class, 'TEMPLATE' => FacebookOutboundTemplateContent::class, 'TEXT' => FacebookOutboundTextContent::class, 'UTILITY' => FacebookOutboundUtilityMessageContent::class, 'VIDEO' => FacebookOutboundVideoContent::class]), Required]
    public FacebookOutboundAudioContent|FacebookOutboundCommentContent|FacebookOutboundDocumentContent|FacebookOutboundImageContent|FacebookOutboundLocationContent|FacebookOutboundMarketingMessageContent|FacebookOutboundOptInFollowupContent|FacebookOutboundPostContent|FacebookOutboundSenderActionContent|FacebookOutboundTemplateContent|FacebookOutboundTextContent|FacebookOutboundUtilityMessageContent|FacebookOutboundVideoContent $content;

    #[Required, Items(min: 1)]
    public FacebookMessageDestinations $destinations;

    public NonMsisdnMessageFailoverOptions4 $options;

    public FacebookMessageQuickReplies $quickReplies;

    #[Required, Length(min: 1)]
    public string $sender;

    public AdvancedWebhooksWithSeen2 $webhooks;
}
