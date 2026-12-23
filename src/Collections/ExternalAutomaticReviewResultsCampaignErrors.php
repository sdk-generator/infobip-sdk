<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ExternalAutomaticReviewError;
use \TypedArray\TypedCollection;

final class ExternalAutomaticReviewResultsCampaignErrors extends TypedCollection
{
    protected ExternalAutomaticReviewError $type;
}
