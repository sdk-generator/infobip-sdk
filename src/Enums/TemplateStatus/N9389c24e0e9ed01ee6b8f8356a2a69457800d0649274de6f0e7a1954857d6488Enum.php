<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\TemplateStatus;

/**
 * Current approval status of the template in the review process.
 *
 * Used by:
 * - 9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488.TemplateStatus
 * - f6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3.TemplateStatus
 */
enum N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488Enum: string
{
    case APPROVED = 'APPROVED';
    case DECLINED = 'DECLINED';
    case PENDING = 'PENDING';
}
