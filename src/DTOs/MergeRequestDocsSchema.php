<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MergeRequestDocsSchemaPersons;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MergeRequestDocsSchema extends DTO
{
    #[Required, Items(min: 1, max: 1000)]
    public MergeRequestDocsSchemaPersons $persons;
}
