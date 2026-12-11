<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status indicating the type of operation performed on a person profile during upsert
 *
 * Used by:
 * - 41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2.UpsertOperationStatusV3
 */
enum UpsertOperationStatusV3Enum: string
{
    case CREATED = 'CREATED';
    case NOTMODIFIED = 'NOT_MODIFIED';
    case UPDATED = 'UPDATED';
}
