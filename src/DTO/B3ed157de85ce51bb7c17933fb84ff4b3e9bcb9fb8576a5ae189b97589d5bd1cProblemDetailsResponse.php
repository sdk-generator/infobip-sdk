<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cProblemDetailsResponseErrors;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cProblemDetailsResponse extends DTO
{
    public B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cProblemDetailsResponseErrors $errors;

    #[Required, Format('int32')]
    public int $status;

    #[Required]
    public string $title;

    public string $traceId;

    #[Required]
    public string $type;
}
