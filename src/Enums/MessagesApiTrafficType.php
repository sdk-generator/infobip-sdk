<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiTrafficType: string
{
    case PROMOTIONAL = 'PROMOTIONAL';
    case TRANSACTIONAL = 'TRANSACTIONAL';
}
