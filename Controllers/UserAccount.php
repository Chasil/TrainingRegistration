<?php

namespace modzelewski\Controllers;

use modzelewski\Models\Training;
use modzelewski\Models\User;

class UserAccount
{
    public function customMenu($items): array
    {
        $myMenu = [
            'customer-certificates' => 'Certyfikaty',
            'customer-trainings' => 'Szkolenia',
            'customer-materials' => 'Materiały',
            'orders' => $items['orders'],
            'edit-account' => $items['edit-account'],
            'customer-logout' => $items['customer-logout'],
        ];

        $myMenu['edit-account'] = 'Ustawienia';

        return $myMenu;
    }

    public function rewriteEndpoints()
    {
        add_rewrite_endpoint('customer-certificates', EP_ROOT | EP_PAGES);
        add_rewrite_endpoint('customer-trainings', EP_ROOT | EP_PAGES);
        add_rewrite_endpoint('customer-materials', EP_ROOT | EP_PAGES);
    }

    public function certificates()
    {
        $userID = get_current_user_id();

        $userManager = new User();
        $userTrainings = $userManager->getTrainings($userID);

        $uploadData = wp_upload_dir();
        $uploadPath = $uploadData['path'] . '/certyfikaty/';
        $certificates = [];
        $dirFiles = scandir($uploadPath);

        foreach ($dirFiles as $key => $file) {
            $parts = explode('_', $file);
            if ((int) $parts[0] === $userID) {
                $certificates[$key]['name'] = $file;
                $certificates[$key]['training_id'] = $parts[1];
            }
        }

        include_once dirname(__DIR__, 1) . '/templates/customer/certificates.php';
    }

    public function trainings()
    {
        $userID = get_current_user_id();

        $userManager = new User();
        $userTrainings = $userManager->getTrainings($userID);

        $productManager = new Product();

        include_once dirname(__DIR__, 1) . '/templates/customer/trainings.php';
    }

    public function materials()
    {
        $userID = get_current_user_id();

        $userManager = new User();
        $userTrainings = $userManager->getTrainings($userID);

        $productID = 0;
        if ($userTrainings) {
            $productID = $userTrainings[0]->product_id;
        }

        $trainingManager = new Training();
        $trainingVideoMaterials = $trainingManager->getVideoMaterials($productID);

        $productManager = new Product();
        $videoMaterialEndDate = $productManager->getVideoMaterialEndDate($productID);

        $productManager = new Product();

        $now = new \DateTime();
        $expireDate = new \DateTime($videoMaterialEndDate);

        include_once dirname(__DIR__, 1) . '/templates/customer/materials.php';
    }
}
