<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.FormatAwareFacebookEvents.Event
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.SimpleFacebookEvents
 */
enum SimpleFacebookEventsEnum: string
{
    case AUDIENCEUPLOADSTATUS = 'AUDIENCE_UPLOAD_STATUS';
    case CLICK = 'CLICK';
    case CONSENTUPDATE = 'CONSENT_UPDATE';
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
    case SEEN = 'SEEN';
}
