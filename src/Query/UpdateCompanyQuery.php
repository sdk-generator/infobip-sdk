<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class UpdateCompanyQuery extends QueryParams
{
    public string $domain;

    public string $externalId;

    public int $id;

    public string $name;

    public bool $replaceDomains;

    public bool $replaceTags;
}
