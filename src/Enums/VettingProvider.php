<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum VettingProvider: string
{
    case AEGISMOBILE = 'AEGIS_MOBILE';
    case CAMPAIGNVERIFY = 'CAMPAIGN_VERIFY';
    case WMCGLOBAL = 'WMC_GLOBAL';
}
