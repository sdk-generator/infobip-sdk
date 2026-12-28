<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource2\ContactInformation\Push\ByPushRegId\Personalize;

use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public bool $forceDepersonalize;

    public bool $keepAsLead;

    public bool $returnPush;

    public bool $setDeviceAsPrimary;
}
