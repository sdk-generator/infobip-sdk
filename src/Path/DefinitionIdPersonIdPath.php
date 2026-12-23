<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class DefinitionIdPersonIdPath extends UriParams
{
    #[Required]
    public string $definitionId;

    #[Required]
    public string $personId;
}
