<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InteractiveListSectionContent;
use \TypedArray\TypedCollection;

final class InteractiveListActionContentSections extends TypedCollection
{
    protected InteractiveListSectionContent $type;
}
