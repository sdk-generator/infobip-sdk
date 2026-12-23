<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushBulkResponseTo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushBulkResponse extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public int $messageCount;

    #[Required]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushStatusResponse $status;

    #[Required]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushBulkResponseTo $to;
}
