<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\UpsertContactInformationV3DocsSchema;
use \TypedArray\TypedCollection;

final class UpsertPersonV3DocsSchemaContactInformation extends TypedCollection
{
    protected UpsertContactInformationV3DocsSchema $type;
}
