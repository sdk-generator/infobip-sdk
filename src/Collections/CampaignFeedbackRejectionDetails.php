<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RejectionReason;
use \TypedArray\TypedCollection;

final class CampaignFeedbackRejectionDetails extends TypedCollection
{
    protected RejectionReason $type;
}
