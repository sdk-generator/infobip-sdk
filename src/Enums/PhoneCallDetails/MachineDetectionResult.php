<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\PhoneCallDetails;

enum MachineDetectionResult: string
{
    case HUMAN = 'HUMAN';
    case MACHINE = 'MACHINE';
    case NULLModel = 'NULL';
}
