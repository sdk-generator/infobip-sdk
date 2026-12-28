<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CommentListItemResponse extends DTO
{
    #[Required]
    public string $content;

    #[Required]
    public string $createdAt;

    #[Required]
    public UserData $createdBy;

    #[Required]
    public string $id;

    #[Required]
    public string $lastContentUpdatedAt;

    #[Required]
    public UserData $lastContentUpdatedBy;

    public string $lastResolvedAt;

    public UserData $lastSolver;

    #[Required]
    public string $lastUpdatedAt;

    #[Required]
    public bool $resolved;
}
