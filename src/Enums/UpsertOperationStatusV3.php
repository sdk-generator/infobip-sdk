<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum UpsertOperationStatusV3: string
{
    case CREATED = 'CREATED';
    case NOTMODIFIED = 'NOT_MODIFIED';
    case UPDATED = 'UPDATED';
}
