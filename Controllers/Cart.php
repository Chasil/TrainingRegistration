<?php

namespace modzelewski\Controllers;

class Cart
{
    /**
     * @return int
     */
    public function getOrderDetails(): array
    {
        global $woocommerce;

        $cart = $woocommerce->cart;

        foreach ($cart->get_cart() as $cartKey => $item) {
            $cartItem = $cart->get_cart_item($cartKey);
            $productID = $cartItem['product_id'];
            $variationID = $cartItem['variation_id'];
        }

        $product_variations = $cartItem['variation'];

        $trainingUsersAmount = 1;
        $trainingPlace = '';

        if (!empty($product_variations)) {
            foreach ($product_variations as $attribute => $variation_value) {
                if ($attribute === 'attribute_pa_ilosc-osob') {
                    $trainingUsersAmount = $variation_value;
                }
                if ($attribute === 'attribute_pa_miejsce-i-termin') {
                    $trainingPlace = $variation_value;
                }
            }
        }

        return [
            'trainingsUsersAmount' => $trainingUsersAmount,
            'trainingPlace' => $trainingPlace,
            'productID' => $productID,
            'variationID' => $variationID
        ];
    }
}
