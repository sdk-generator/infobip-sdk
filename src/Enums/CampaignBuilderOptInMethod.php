<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CampaignBuilderOptInMethod: string
{
    case IVR = 'IVR';
    case KEYWORD = 'KEYWORD';
    case ONLINE = 'ONLINE';
    case VERBAL = 'VERBAL';
}
