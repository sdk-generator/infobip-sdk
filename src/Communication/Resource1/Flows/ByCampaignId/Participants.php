<?php

declare(strict_types=1);

namespace InfobipSDK\Communication\Resource1\Flows\ByCampaignId;

final class Participants extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** DELETE /communication/1/flows/{campaignId}/participants [operationId: remove-people-from-flow] */
    /**
     * Remove person from flow
     *
     * Removes a participant with given identifier from the flow.
     */
    public static function delete(int $campaignId, ?\InfobipSDK\Params\Query\Communication\Resource1\Flows\ByCampaignId\Participants\Delete $query = null): void
    {
        self::client()->resource(\InfobipSDK\Resources\Communication\Resource1\Flows\ByCampaignId\Participants::class)->delete($campaignId, $query);
    }

    /** POST /communication/1/flows/{campaignId}/participants [operationId: add-people-to-flow] */
    /**
     * Add Person to Flow
     *
     * Creates or updates a person and adds it to Flow
     *
     * @deprecated
     */
    public static function post(int $campaignId, \InfobipSDK\DTOs\N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0\FlowPersonRequest|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\InfobipSDK\Params\Query\Communication\Resource1\Flows\ByCampaignId\Participants\Post $query = null): void
    {
        self::client()->resource(\InfobipSDK\Resources\Communication\Resource1\Flows\ByCampaignId\Participants::class)->post($campaignId, $body, $query);
    }
}
