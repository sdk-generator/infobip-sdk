<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KnowledgeBase\Resource1\ContentTree\Nodes\Post;

use \InfobipSDK\Collections\TreeNodeResponseChildList;
use \InfobipSDK\Enums\{ContentScope, ContentSource, ContentVisibility, Type30};
use \SDKRuntime\Attributes\{Format, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    #[Required, Format('int32')]
    public int $articleCount;

    public ?TreeNodeResponseChildList $childList;

    public bool $hasChildren;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required, NullableField]
    public ?string $parentId;

    #[Required, Format('int32')]
    public int $position;

    #[Required]
    public bool $root;

    #[Required]
    public ContentScope $scope;

    public ContentSource $source;

    #[Required]
    public Type30 $type;

    public ContentVisibility $visibility;
}
