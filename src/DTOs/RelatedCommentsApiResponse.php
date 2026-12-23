<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RelatedCommentsApiResponseNewerComments, RelatedCommentsApiResponseOlderComments};
use \SDKRuntime\Models\DTO;

final class RelatedCommentsApiResponse extends DTO
{
    public MessageApiResponse $conversationsMessage;

    public RelatedCommentsApiResponseNewerComments $newerComments;

    public RelatedCommentsApiResponseOlderComments $olderComments;
}
