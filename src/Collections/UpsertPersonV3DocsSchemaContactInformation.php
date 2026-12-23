<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UpsertContactInformationV3DocsSchema;
use \TypedArray\TypedCollection;

final class UpsertPersonV3DocsSchemaContactInformation extends TypedCollection
{
    protected UpsertContactInformationV3DocsSchema $type;
}
