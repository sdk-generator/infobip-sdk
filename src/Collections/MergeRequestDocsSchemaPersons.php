<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MergePersonV3DocsSchema;
use \TypedArray\TypedCollection;

final class MergeRequestDocsSchemaPersons extends TypedCollection
{
    protected MergePersonV3DocsSchema $type;
}
