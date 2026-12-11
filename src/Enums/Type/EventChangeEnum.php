<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Type;

/**
 * Type of change that has been applied to template.
 *
 * Used by:
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.TemplatePushEventChange.Type
 */
enum EventChangeEnum: string
{
    case TEMPLATECATEGORYUPDATE = 'TEMPLATE_CATEGORY_UPDATE';
    case TEMPLATEQUALITYUPDATE = 'TEMPLATE_QUALITY_UPDATE';
    case TEMPLATESTATUSUPDATE = 'TEMPLATE_STATUS_UPDATE';
}
