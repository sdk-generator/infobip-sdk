<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RelatedMessageApiResponseArray;
use \SDKRuntime\Models\DTO;

final class RelatedCommentsApiResponse extends DTO
{
    public MessageApiResponse $conversationsMessage;

    public RelatedMessageApiResponseArray $newerComments;

    public RelatedMessageApiResponseArray $olderComments;
}
