<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InteractiveListSectionContent;
use \TypedArray\TypedCollection;

final class InteractiveListActionContentSections extends TypedCollection
{
    protected InteractiveListSectionContent $type;
}
