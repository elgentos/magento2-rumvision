<?php declare(strict_types=1);

namespace Elgentos\Rumvision\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class UrlPrecheck implements OptionSourceInterface
{
    public const ENABLED = 'enabled';
    public const DISABLED = 'disabled';
    public const SELECTED = 'selected';

    public function toOptionArray(): array
    {
        return [
            ['value' => self::ENABLED, 'label' => __('Enabled on all pages')],
            ['value' => self::DISABLED, 'label' => __('Disabled (no eval)')],
            ['value' => self::SELECTED, 'label' => __('Enabled, except on selected pages')],
        ];
    }
}
