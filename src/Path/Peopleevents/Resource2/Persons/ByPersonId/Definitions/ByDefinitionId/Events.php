<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Peopleevents\Resource2\Persons\ByPersonId\Definitions\ByDefinitionId;

use \SDKRuntime\Request\UriParams;

final class Events extends UriParams
{
    public string $definitionId;

    public string $personId;
}
