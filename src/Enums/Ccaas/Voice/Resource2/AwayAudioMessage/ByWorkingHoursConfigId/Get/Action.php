<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Ccaas\Voice\Resource2\AwayAudioMessage\ByWorkingHoursConfigId\Get;

enum Action: string
{
    case CALLBACK = 'CALLBACK';
    case RETURNTOIVR = 'RETURN_TO_IVR';
}
