<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    Category, F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLanguage,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaStatus
};
use \SDKRuntime\Models\DTO;

final class N18564d7c4791a7efa60d2b6c8cb85f3f93b60abdd39e67aaeb1d653e4aff3ecdV1TemplateApiResponse extends DTO
{
    public int $businessAccountId;

    public Category $category;

    public string $id;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLanguage $language;

    public string $name;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaStatus $status;

    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1TemplateStructureApiData $structure;
}
