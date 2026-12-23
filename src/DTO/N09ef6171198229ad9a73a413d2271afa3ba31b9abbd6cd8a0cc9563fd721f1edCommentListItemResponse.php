<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edCommentListItemResponse extends DTO
{
    #[Required]
    public string $content;

    #[Required]
    public string $createdAt;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUserData $createdBy;

    #[Required]
    public string $id;

    #[Required]
    public string $lastContentUpdatedAt;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUserData $lastContentUpdatedBy;

    public string $lastResolvedAt;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUserData $lastSolver;

    #[Required]
    public string $lastUpdatedAt;

    #[Required]
    public bool $resolved;
}
