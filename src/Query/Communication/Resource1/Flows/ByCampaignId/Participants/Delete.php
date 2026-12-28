<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Communication\Resource1\Flows\ByCampaignId\Participants;

use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public string $email;

    public string $externalId;

    public string $phone;
}
