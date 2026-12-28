<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Subscriptions\Resource1\Subscription\ByChannel;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $applicationId;

    public Strings $callsConfigurationId;

    public string $channel;

    public Strings $entityId;

    public string $page;

    public Strings $resource;

    public string $size;

    public Strings $user;
}
