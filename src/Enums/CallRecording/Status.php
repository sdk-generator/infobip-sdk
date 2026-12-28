<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\CallRecording;

enum Status: string
{
    case FAILED = 'FAILED';
    case PARTIALLYFAILED = 'PARTIALLY_FAILED';
    case SUCCESSFUL = 'SUCCESSFUL';
}
