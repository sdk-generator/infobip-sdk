<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\{
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaEditSubCategory,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaNewTemplateCategory
};
use \SDKRuntime\Models\DTO;

final class F7a48ff9966e7ac9fef5292e0b74f7ccc796492cacffd985bfded901992c414bTemplateEditPublicApiRequest extends DTO
{
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaNewTemplateCategory $category;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaPlatform $platform;

    public stdClass $structure;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaEditSubCategory $subCategory;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaEditValidityPeriod $validityPeriod;
}
