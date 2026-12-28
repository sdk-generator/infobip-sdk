<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TemplateCategoryPushEventChangeType: string
{
    case TEMPLATECATEGORYUPDATE = 'TEMPLATE_CATEGORY_UPDATE';
    case TEMPLATEQUALITYUPDATE = 'TEMPLATE_QUALITY_UPDATE';
    case TEMPLATESTATUSUPDATE = 'TEMPLATE_STATUS_UPDATE';
}
