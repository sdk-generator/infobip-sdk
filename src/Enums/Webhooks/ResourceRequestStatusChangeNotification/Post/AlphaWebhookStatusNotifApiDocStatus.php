<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Webhooks\ResourceRequestStatusChangeNotification\Post;

enum AlphaWebhookStatusNotifApiDocStatus: string
{
    case COMPLETED = 'COMPLETED';
    case EXPIRED = 'EXPIRED';
    case REJECTED = 'REJECTED';
    case UPDATEREQUESTED = 'UPDATE_REQUESTED';
    case UPDATEREQUESTEDBYINTERNALREVIEWER = 'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER';
}
