<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentVisibility,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edWorkflowStatus
};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleVersionDetailResponse extends DTO
{
    #[Required, Format('int32')]
    public int $attachmentsAdded;

    #[Required, Format('int32')]
    public int $attachmentsRemoved;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUserData $author;

    #[Required]
    public bool $contentModified;

    #[Required]
    public int $id;

    #[Required]
    public bool $nameModified;

    #[Required, Format('int32')]
    public int $tagsAdded;

    #[Required, Format('int32')]
    public int $tagsRemoved;

    #[Required]
    public string $versionTimestamp;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentVisibility $visibility;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edWorkflowStatus $workflowStatus;

    #[Required]
    public bool $workflowStatusModified;
}
