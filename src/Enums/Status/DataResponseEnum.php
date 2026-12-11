<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * Status of the flow.
 *
 * Used by:
 * - 0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19.FlowDataResponse.Status
 */
enum DataResponseEnum: string
{
    case BLOCKED = 'BLOCKED';
    case DEPRECATED = 'DEPRECATED';
    case DRAFT = 'DRAFT';
    case PUBLISHED = 'PUBLISHED';
    case THROTTLED = 'THROTTLED';
}
