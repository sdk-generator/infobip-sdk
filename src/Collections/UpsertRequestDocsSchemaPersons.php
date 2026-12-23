<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\UpsertPersonV3DocsSchema;
use \TypedArray\TypedCollection;

final class UpsertRequestDocsSchemaPersons extends TypedCollection
{
    protected UpsertPersonV3DocsSchema $type;
}
