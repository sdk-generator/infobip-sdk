<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\StatusRequest;

enum MachineDetectionResult: string
{
    case HUMAN = 'HUMAN';
    case MACHINE = 'MACHINE';
}
