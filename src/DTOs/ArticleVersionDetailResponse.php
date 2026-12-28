<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ContentVisibility, WorkflowStatus};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ArticleVersionDetailResponse extends DTO
{
    #[Required, Format('int32')]
    public int $attachmentsAdded;

    #[Required, Format('int32')]
    public int $attachmentsRemoved;

    #[Required]
    public UserData $author;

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
    public ContentVisibility $visibility;

    #[Required]
    public WorkflowStatus $workflowStatus;

    #[Required]
    public bool $workflowStatusModified;
}
