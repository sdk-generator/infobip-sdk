<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PublicDialogState: string
{
    case CREATED = 'CREATED';
    case ESTABLISHED = 'ESTABLISHED';
    case FAILED = 'FAILED';
    case FINISHED = 'FINISHED';
    case PREESTABLISHED = 'PRE_ESTABLISHED';
    case TRANSFERRING = 'TRANSFERRING';
}
