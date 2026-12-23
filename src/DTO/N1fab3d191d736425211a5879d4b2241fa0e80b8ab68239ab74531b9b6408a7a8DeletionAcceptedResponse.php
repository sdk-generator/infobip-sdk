<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1fab3d191d736425211a5879d4b2241fa0e80b8ab68239ab74531b9b6408a7a8DeletionAcceptedResponse extends DTO
{
    public string $bulkId;

    public string $campaignId;

    #[Required]
    public string $message;

    public string $messageId;

    public Strings $messageIds;
}
