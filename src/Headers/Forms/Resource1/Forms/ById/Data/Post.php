<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Forms\Resource1\Forms\ById\Data;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('ib-submission-form-campaign')]
    public string $ibSubmissionFormCampaign;

    #[Wire('ib-submission-source')]
    public string $ibSubmissionSource;
}
