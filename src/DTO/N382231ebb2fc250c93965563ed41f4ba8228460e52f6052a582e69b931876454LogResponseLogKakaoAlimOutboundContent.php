<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454LogResponseLogKakaoAlimOutboundContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454LogResponseLogKakaoAlimOutboundContent extends DTO
{
    #[ResponseOnly]
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454CursorPageInfo $cursor;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454LogResponseLogKakaoAlimOutboundContentResults $results;
}
