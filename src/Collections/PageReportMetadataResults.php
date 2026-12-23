<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ReportMetadata;
use \TypedArray\TypedCollection;

final class PageReportMetadataResults extends TypedCollection
{
    protected ReportMetadata $type;
}
