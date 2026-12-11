<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2.WhatsAppCarouselActionType
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.MediaCarouselActionType
 */
enum WhatsAppCarouselActionTypeEnum: string
{
    case QUICKREPLY = 'QUICK_REPLY';
    case URL = 'URL';
}
