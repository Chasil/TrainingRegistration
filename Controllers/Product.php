<?php

namespace modzelewski\Controllers;

class Product
{
    public function removeQuantityButton($return, $product): bool
    {
        return true;
    }

    public function transformVariantSlugIntoTitle(string $variationSlug): string
    {
        $title = str_replace('-', ' ', $variationSlug);
        return ucwords($title);
    }

    public function addZoom(string $link, int $productID): void
    {
        global $wpdb;

        $wpdb->update(
            'wp_trainings_users',
            array(
                'zoom' => $link
            ),
            array(
                'product_id' => $productID
            )
        );
    }

    public function getZoom(int $productID): ?string
    {
        global $wpdb;

        return $wpdb->get_var("SELECT zoom FROM wp_trainings_users 
                                WHERE product_id = $productID
                                GROUP BY product_id");
    }

    public function getMaterials(int $productID): ?string
    {
        global $wpdb;

        return $wpdb->get_var("SELECT material FROM wp_trainings_users 
                                WHERE product_id = $productID
                                GROUP BY product_id");
    }

    public function getMaterialsVideo(int $productID): ?array
    {
        global $wpdb;

        return $wpdb->get_results("SELECT * FROM wp_training_material_video
									WHERE product_id = $productID");
    }

    public function isActive(int $productID): ?bool
    {
        global $wpdb;

        return $wpdb->get_var("SELECT active FROM wp_trainings_users 
                                WHERE product_id = $productID
                                GROUP BY product_id");
    }

    public function setActive(int $isActive, int $productID): void
    {
        global $wpdb;

        $wpdb->update(
            'wp_trainings_users',
            array(
                'active' => $isActive
            ),
            array(
                'product_id' => $productID
            )
        );
    }

    public function setVideoMaterialEndDate(int $productID, string $endDate): void
    {
        global $wpdb;

        $wpdb->replace('wp_training_material_video_end',
            array(
                'training_id' => $productID,
                'end_date' => $endDate
            )
        );
    }

    public function getVideoMaterialEndDate(int $trainingID): ?string
    {
        global $wpdb;

        return $wpdb->get_var("SELECT end_date FROM wp_training_material_video_end WHERE training_id = $trainingID");
    }
}