<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the conversion. Can be `PURCHASE` or `LEAD_SUBMITTED`.
 *
 * Used by:
 * - d787c8758e54290e2bc82a005b86f9050517ec4ab2e17f0a4cc0942f51132c33.ConversionType
 */
enum ConversionTypeEnum: string
{
    case LEADSUBMITTED = 'LEAD_SUBMITTED';
    case PURCHASE = 'PURCHASE';
}
