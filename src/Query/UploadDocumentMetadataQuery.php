<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class UploadDocumentMetadataQuery extends QueryParams
{
    public string $applicationId;

    public string $entityId;
}
