<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class PersonalizePushInstanceQuery extends QueryParams
{
    public bool $forceDepersonalize;

    public bool $keepAsLead;

    public bool $returnPush;

    public bool $setDeviceAsPrimary;
}
