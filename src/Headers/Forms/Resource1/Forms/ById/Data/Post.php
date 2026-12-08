<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Forms\Resource1\Forms\ById\Data;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'ib-submission-form-campaign' => 'ibSubmissionFormCampaign',
            'ib-submission-source' => 'ibSubmissionSource',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'ib-submission-form-campaign' => 'ibSubmissionFormCampaign',
        'ib-submission-source' => 'ibSubmissionSource',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'ibSubmissionFormCampaign' => 'ib-submission-form-campaign',
        'ibSubmissionSource' => 'ib-submission-source',
    ];

    public ?string $ibSubmissionFormCampaign;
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
