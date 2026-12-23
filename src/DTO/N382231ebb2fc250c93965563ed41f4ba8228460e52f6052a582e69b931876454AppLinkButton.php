<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454AppLinkButton extends DTO
{
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ButtonType $type;

    #[Length(min: 0, max: 28)]
    public string $name;

    #[Length(min: 1, max: 500)]
    public string $schemeAndroid;

    #[Length(min: 1, max: 500)]
    public string $schemeIos;

    #[Length(min: 1, max: 500)]
    public string $urlMobile;

    #[Length(min: 1, max: 500)]
    public string $urlPc;
}
