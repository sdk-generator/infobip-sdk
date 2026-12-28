<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\NumberIntelligenceQueryResultResponse\NiAttributes;

enum NationalIdentityNumberMatchModel: string
{
    case MATCHED = 'MATCHED';
    case NOTMATCHED = 'NOT_MATCHED';
    case NODATA = 'NO_DATA';
}
