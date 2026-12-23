<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class DefinitionsResponseBody extends DTO
{
    #[ResponseOnly]
    public Strings $definitionIdList;
}
