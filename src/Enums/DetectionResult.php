<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DetectionResult: string
{
    case HUMAN = 'HUMAN';
    case MACHINE = 'MACHINE';
}
