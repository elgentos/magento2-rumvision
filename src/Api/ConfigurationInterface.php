<?php

namespace Elgentos\Rumvision\Api;

interface ConfigurationInterface
{
    public const CONFIG_RUMVISION_ENABLED            = 'elgentos_rumvision/general/enabled',
                 CONFIG_RUMVISION_TRACKING_ID       = 'elgentos_rumvision/general/tracking_id',
                 CONFIG_RUMVISION_HOST_NAME         = 'elgentos_rumvision/general/hostname',
                 CONFIG_RUMVISION_SAMPLING_RATE     = 'elgentos_rumvision/general/sampling_rate',
                 CONFIG_RUMVISION_EXCLUDED_BOT_PATTERNS = 'elgentos_rumvision/general/excluded_bot_patterns',
                 CONFIG_RUMVISION_URL_PRECHECK = 'elgentos_rumvision/general/url_precheck',
                 CONFIG_RUMVISION_SKIP_PRECHECK_ON = 'elgentos_rumvision/general/skip_precheck_on';

    public function isEnabled(?int $storeId = null): bool;

    public function getTrackingId(?int $storeId = null) :string;

    public function getHostName(?int $storeId = null) :string;

    public function getSamplingRate(?int $storeId = null) :int;

    public function getExcludedBotPatterns(?int $storeId = null) :string;

    public function getUrlPrecheck(?int $storeId = null): string;

    public function getSkipPrecheckOn(?int $storeId = null): string;

}
