<?php

class giftforyouGetGiftFrontendAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa('shop')->getPlugin('giftforyou');
        $products = giftforyouPlugin::getGiftProducts();

        if (waRequest::isXMLHttpRequest()) {
            // AJAX-запросы
            $this->handleAjax($products);
            return;
        }

        $this->setThemeTemplate('string:Подарок для вас');
        $this->getResponse()->setTitle('Подарок для вас!');

        $this->view->assign(array(
            'products' => $products,
            'has_products' => !empty($products),
        ));
    }

    private function handleAjax($products)
    {
        $response = array('status' => 'fail');

        $action = waRequest::post('action');

        if ($action == 'get_gift' && !empty($products)) {
            $product = $products[array_rand($products)];

            $response = array(
                'status' => 'ok',
                'product' => array(
                    'id'    => $product['id'],
                    'name'  => $product['name'],
                    'image' => shopImage::getUrl($product['image_id'] ? $product : null, '200x200'),
                    'price' => shop_currency($product['price'], $product['currency'], null, false),
                    'url'   => wa()->getRouteUrl('shop/frontend/product', array('product_url' => $product['url'])),
                )
            );
        }

        if ($action == 'send_email' && waRequest::post('email')) {
            $email = waRequest::post('email');
            $product = waRequest::post('product', array(), 'array');

            if (filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($product['name'])) {
                $this->sendGiftEmail($email, $product);
                $response = array('status' => 'ok', 'message' => 'Письмо отправлено!');
            } else {
                $response['error'] = 'Некорректный email';
            }
        }

        echo json_encode($response);
        exit;
    }

    private function sendGiftEmail($email, $product)
    {
        $mailer = new waMailMessage();
        $mailer->setTo($email);
        $mailer->setSubject('Ваш подарок!');
        $mailer->setFrom(array('no-reply@'.waRequest::server('HTTP_HOST') => wa()->accountName()));

        $body = "Здравствуйте!\n\n";
        $body .= "Ваш подарок — товар: «{$product['name']}»\n";
        $body .= "Цена: {$product['price']}\n";
        $body .= "Ссылка: {$product['url']}\n\n";
        $body .= "Спасибо, что участвуете в акции!";

        $mailer->setBody($body);
        $mailer->send();
    }
}
