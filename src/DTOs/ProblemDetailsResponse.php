<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ProblemDetailsResponseErrors;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProblemDetailsResponse extends DTO
{
    public ProblemDetailsResponseErrors $errors;

    #[Required, Format('int32')]
    public int $status;

    #[Required]
    public string $title;

    public string $traceId;

    #[Required]
    public string $type;
}
