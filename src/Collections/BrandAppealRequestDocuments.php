<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\AppealDocument;
use \TypedArray\TypedCollection;

final class BrandAppealRequestDocuments extends TypedCollection
{
    protected AppealDocument $type;
}
