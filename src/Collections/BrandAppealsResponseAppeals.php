<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BrandAppealPreview;
use \TypedArray\TypedCollection;

final class BrandAppealsResponseAppeals extends TypedCollection
{
    protected BrandAppealPreview $type;
}
