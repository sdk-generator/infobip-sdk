<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class AddPeopleToFlowQuery extends QueryParams
{
    public string $email;

    public string $externalId;

    public string $phone;
}
