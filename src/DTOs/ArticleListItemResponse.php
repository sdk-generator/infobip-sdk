<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{ContentScope, ContentSource, ContentVisibility, WorkflowStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ArticleListItemResponse extends DTO
{
    public Strings $breadcrumb;

    #[Required]
    public string $id;

    #[Required]
    public string $lastUpdatedAt;

    #[Required]
    public string $name;

    #[Required]
    public ContentScope $scope;

    public ContentSource $source;

    #[Required]
    public WorkflowStatus $status;

    #[Required]
    public Strings $tags;

    #[Required]
    public ContentVisibility $visibility;
}
