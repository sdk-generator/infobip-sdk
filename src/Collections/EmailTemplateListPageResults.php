<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EmailTemplateListItem;
use \TypedArray\TypedCollection;

final class EmailTemplateListPageResults extends TypedCollection
{
    protected EmailTemplateListItem $type;
}
