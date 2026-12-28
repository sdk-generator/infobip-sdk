<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\NumberRegistration\Resource1\Campaigns\ByCampaignId\NetworkStatuses\Get;

enum Network: string
{
    case ATT = 'ATT';
    case CLEARSKY = 'CLEARSKY';
    case CSPIRE = 'C_SPIRE';
    case DISHNETWORK = 'DISH_NETWORK';
    case GOOGLEFI = 'GOOGLE_FI';
    case GOOGLEVOICE = 'GOOGLE_VOICE';
    case INTEROP = 'INTEROP';
    case LIBERTY = 'LIBERTY';
    case SPECTRUM = 'SPECTRUM';
    case TRACFONE = 'TRACFONE';
    case TMOBILE = 'T_MOBILE';
    case USCELLULAR = 'US_CELLULAR';
    case VERIZON = 'VERIZON';
    case XFINITY = 'XFINITY';
}
