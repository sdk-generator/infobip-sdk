<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Communication\Resource1\Flows\ByCampaignId\Participants\Post;

use \InfobipSDK\DTOs\Communication\Resource1\Flows\ByCampaignId\Participants\Post\CommonPushContact;
use \TypedArray\TypedCollection;

final class CommonPushContactArray extends TypedCollection
{
    protected CommonPushContact $type;
}
