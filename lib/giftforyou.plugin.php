<?php

class giftforyouPlugin extends shopPlugin
{
    public function routing($route)
    {
        return array(
            'gift' => array(
                'action' => 'getGift',
            ),
        );
    }

    // Сохранение настроек
    public static function saveSettings($settings)
    {
        self::setSettings($settings);
    }

    // Получить список товаров
    public static function getGiftProducts()
    {
        $product_ids = self::getSetting('product_ids');
        if (!$product_ids) {
            return array();
        }

        $product_ids = preg_split('/[\s,]+/', $product_ids, -1, PREG_SPLIT_NO_EMPTY);
        $product_ids = array_map('intval', $product_ids);

        $collection = new shopProductsCollection('id/'.implode(',', $product_ids));
        $products = $collection->getProducts('*', 0, count($product_ids));

        return $products;
    }
}
