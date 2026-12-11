<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Business category of the template, used for classification and approval routing.
 *
 * Used by:
 * - 9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488.TemplateCategory
 * - f6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3.TemplateCategory
 */
enum TemplateCategoryEnum: string
{
    case OTP = 'OTP';
    case TRANSACTIONAL = 'TRANSACTIONAL';
}
