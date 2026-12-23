<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ChatbotSwitchButton extends DTO
{
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ButtonType $type;

    #[Length(min: 0, max: 50)]
    public string $chatEvent;

    #[Length(min: 0, max: 50)]
    public string $chatExtra;

    #[Length(min: 0, max: 28)]
    public string $name;
}
