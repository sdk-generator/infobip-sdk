<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimRequest extends DTO
{
    #[Required, Items(min: 1)]
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimRequestMessages $messages;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimMessageRequestOptions $options;
}
