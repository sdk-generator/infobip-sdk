<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AmdStatus: string
{
    case HUMAN = 'HUMAN';
    case MACHINE = 'MACHINE';
    case MACHINEEOMBEEP = 'MACHINE_EOM_BEEP';
    case MACHINEEOMSILENCE = 'MACHINE_EOM_SILENCE';
    case MACHINEEOMTIMEOUT = 'MACHINE_EOM_TIMEOUT';
}
