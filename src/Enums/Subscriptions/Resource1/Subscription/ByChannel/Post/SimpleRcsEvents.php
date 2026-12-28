<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post;

enum SimpleRcsEvents: string
{
    case CAPCHECK = 'CAP_CHECK';
    case CLICK = 'CLICK';
    case CONVERSATIONSTARTED = 'CONVERSATION_STARTED';
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
    case PROVIDERUPDATE = 'PROVIDER_UPDATE';
    case SEEN = 'SEEN';
    case SENDERLAUNCHUPDATE = 'SENDER_LAUNCH_UPDATE';
    case SENDERUPDATE = 'SENDER_UPDATE';
    case SUGGESTION = 'SUGGESTION';
    case TEMPLATEUPDATE = 'TEMPLATE_UPDATE';
    case TESTNUMBERUPDATE = 'TEST_NUMBER_UPDATE';
    case TYPINGINDICATOR = 'TYPING_INDICATOR';
}
