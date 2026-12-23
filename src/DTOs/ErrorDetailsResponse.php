<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ErrorDetailsResponseDetails;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ErrorDetailsResponse extends DTO
{
    #[Required, Format('int32')]
    public int $code;

    public ErrorDetailsResponseDetails $details;

    #[Required, Format('int32')]
    public int $index;

    #[Required]
    public string $message;
}
