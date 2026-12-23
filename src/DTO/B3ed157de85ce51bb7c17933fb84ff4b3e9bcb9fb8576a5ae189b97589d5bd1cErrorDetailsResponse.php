<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cErrorDetailsResponseDetails;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cErrorDetailsResponse extends DTO
{
    #[Required, Format('int32')]
    public int $code;

    public B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cErrorDetailsResponseDetails $details;

    #[Required, Format('int32')]
    public int $index;

    #[Required]
    public string $message;
}
