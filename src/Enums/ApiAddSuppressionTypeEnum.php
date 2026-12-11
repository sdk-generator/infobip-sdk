<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of suppression.
 *
 * Used by:
 * - 53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1.ApiAddSuppressionType
 */
enum ApiAddSuppressionTypeEnum: string
{
    case BOUNCE = 'BOUNCE';
    case COMPLAINT = 'COMPLAINT';
}
