<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LiveChatOutboundContentType: string
{
    case AIAGENTREPLY = 'AI_AGENT_REPLY';
    case AUDIO = 'AUDIO';
    case CALL = 'CALL';
    case CAROUSEL = 'CAROUSEL';
    case CUSTOMDATA = 'CUSTOM_DATA';
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case LIVECHATBUTTON = 'LIVE_CHAT_BUTTON';
    case LIVECHATKNOWLEDGEBASEARTICLE = 'LIVE_CHAT_KNOWLEDGE_BASE_ARTICLE';
    case LIVECHATKNOWLEDGEBASESEARCH = 'LIVE_CHAT_KNOWLEDGE_BASE_SEARCH';
    case QUICKREPLY = 'QUICK_REPLY';
    case SURVEYREQUEST = 'SURVEY_REQUEST';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
