<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeletionAcceptedResponse extends DTO
{
    public string $bulkId;

    public string $campaignId;

    #[Required]
    public string $message;

    public string $messageId;

    public Strings $messageIds;
}
