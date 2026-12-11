<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Forms\Resource1\Forms\ById\Data;

final class Post extends \SDKGenerator\Runtime\Headers
{
    #[\SDKGenerator\Runtime\Wire('ib-submission-form-campaign')]
    public ?string $ibSubmissionFormCampaign;
    #[\SDKGenerator\Runtime\Wire('ib-submission-source')]
    public ?string $ibSubmissionSource;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $ibSubmissionFormCampaign = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ibSubmissionSource = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ibSubmissionFormCampaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ibSubmissionFormCampaign = $ibSubmissionFormCampaign;
        }
        if ($ibSubmissionSource !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ibSubmissionSource = $ibSubmissionSource;
        }
        $this->validateLevel('request');
    }
}
