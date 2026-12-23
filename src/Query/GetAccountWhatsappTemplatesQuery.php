<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\{
    GetAccountWhatsappTemplatesQueryCategory, GetAccountWhatsappTemplatesQueryLanguage,
    GetAccountWhatsappTemplatesQueryStatus, Strings
};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetAccountWhatsappTemplatesQuery extends QueryParams
{
    public string $applicationId;

    public GetAccountWhatsappTemplatesQueryCategory $category;

    public string $entityId;

    public GetAccountWhatsappTemplatesQueryLanguage $language;

    public string $name;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    public Strings $sender;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public GetAccountWhatsappTemplatesQueryStatus $status;
}
