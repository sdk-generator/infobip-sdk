<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagePersistencePolicy: string
{
    case PERSISTALL = 'PERSIST_ALL';
    case PERSISTNONE = 'PERSIST_NONE';
}
