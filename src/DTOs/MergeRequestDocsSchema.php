<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MergePersonV3DocsSchemaArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MergeRequestDocsSchema extends DTO
{
    #[Required, Length(min: 1, max: 1000)]
    public MergePersonV3DocsSchemaArray $persons;
}
