<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BrandAppealPreview;
use \TypedArray\TypedCollection;

final class BrandAppealsResponseAppeals extends TypedCollection
{
    protected BrandAppealPreview $type;
}
