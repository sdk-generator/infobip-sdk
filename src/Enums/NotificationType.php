<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NotificationType: string
{
    case AUDIENCEUPLOADSTATUS = 'AUDIENCE_UPLOAD_STATUS';
    case MARKETINGCLICK = 'MARKETING_CLICK';
}
