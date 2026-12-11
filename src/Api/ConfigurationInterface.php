<?php

namespace Elgentos\Rumvision\Api;

interface ConfigurationInterface
{
    public const CONFIG_RUMVISION_ENABLED            = 'elgentos_rumvision/general/enabled',
                 CONFIG_RUMVISION_TRACKING_ID       = 'elgentos_rumvision/general/tracking_id',
                 CONFIG_RUMVISION_HOST_NAME         = 'elgentos_rumvision/general/hostname',
                 CONFIG_RUMVISION_SAMPLING_RATE     = 'elgentos_rumvision/general/sampling_rate',
                 CONFIG_RUMVISION_EXCLUDED_BOT_PATTERNS = 'elgentos_rumvision/general/excluded_bot_patterns',
                 CONFIG_RUMVISION_PRECHECK_MODE     = 'elgentos_rumvision/general/precheck_mode',
                 CONFIG_RUMVISION_PRECHECK_SKIP_ACTIONS = 'elgentos_rumvision/general/precheck_skip_actions';

    public const PRECHECK_MODE_ENABLED = 'enabled',
                 PRECHECK_MODE_DISABLED = 'disabled',
                 PRECHECK_MODE_SKIP_ACTIONS = 'skip_actions';

    public function isEnabled(?int $storeId = null): bool;

    public function getTrackingId(?int $storeId = null) :string;

    public function getHostName(?int $storeId = null) :string;

    public function getSamplingRate(?int $storeId = null) :int;

    public function getExcludedBotPatterns(?int $storeId = null) :string;

    public function getPrecheckMode(?int $storeId = null) :string;

    public function getPrecheckSkipActions(?int $storeId = null) :string;

}
