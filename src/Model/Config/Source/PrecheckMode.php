<?php declare(strict_types=1);
/**
 * Copyright © Elgentos. All rights reserved.
 * https://elgentos.nl
 */

namespace Elgentos\Rumvision\Model\Config\Source;

use Elgentos\Rumvision\Api\ConfigurationInterface;
use Magento\Framework\Data\OptionSourceInterface;

class PrecheckMode implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            [
                'value' => ConfigurationInterface::PRECHECK_MODE_ENABLED,
                'label' => __('Enabled on all pages'),
            ],
            [
                'value' => ConfigurationInterface::PRECHECK_MODE_DISABLED,
                'label' => __('Disabled (no eval)'),
            ],
            [
                'value' => ConfigurationInterface::PRECHECK_MODE_SKIP_ACTIONS,
                'label' => __('Enabled, except on selected pages'),
            ],
        ];
    }
}
