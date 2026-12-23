<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class RemovePeopleFromFlowQuery extends QueryParams
{
    public string $email;

    public string $externalId;

    public string $phone;
}
