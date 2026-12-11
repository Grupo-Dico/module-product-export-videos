<?php
declare(strict_types=1);

namespace LeanCommerce\ProductVideoExport\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\Store;

/**
 * Report whether a store can upload videos, without affecting the export output.
 */
class VideoConfigurationValidator
{
    public const YOUTUBE_API_KEY_PATH = 'catalog/product_video/youtube_api_key';

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    /**
     * Tell whether Magento's Admin can fetch video information in the store's scope.
     *
     * The default (admin) store resolves the default scope, where Magento stores the key.
     *
     * @param int $storeId
     * @return bool
     */
    public function isUploadConfigured(int $storeId): bool
    {
        $value = $storeId === Store::DEFAULT_STORE_ID
            ? $this->scopeConfig->getValue(self::YOUTUBE_API_KEY_PATH)
            : $this->scopeConfig->getValue(self::YOUTUBE_API_KEY_PATH, ScopeInterface::SCOPE_STORE, $storeId);
        return is_string($value) && trim($value) !== '';
    }
}
