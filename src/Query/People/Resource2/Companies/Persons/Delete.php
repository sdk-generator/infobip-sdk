<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource2\Companies\Persons;

use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public string $domain;

    public string $externalId;

    public int $id;

    public string $name;
}
