<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ExternalAutomaticReviewError;
use \TypedArray\TypedCollection;

final class ExternalAutomaticReviewResultsCampaignErrors extends TypedCollection
{
    protected ExternalAutomaticReviewError $type;
}
