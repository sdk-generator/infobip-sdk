<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Sub category of template. It is required only if edited template has already sub category.
 *
 * Used by:
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.DefaultTemplateApiResponse.SubCategory
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.DefaultTemplatePublicApiRequest.SubCategory
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.editSubCategory
 */
enum EditSubCategoryEnum: string
{
    case ORDERSTATUS = 'ORDER_STATUS';
}
