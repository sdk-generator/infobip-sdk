<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetASingleCompanyByNameOrAListOfCompaniesQuery extends QueryParams
{
    public string $domain;

    public string $externalId;

    public string $filter;

    public int $id;

    public bool $includeTotalCount;

    #[Format('int32')]
    public int $limit;

    public string $name;

    public string $orderBy;

    #[Format('int32')]
    public int $page;
}
