<?php

declare(strict_types=1);

namespace modzelewski\Controllers;

use modzelewski\Models\FileUploader;
use modzelewski\Models\Training;
use modzelewski\Models\Trainings;
use modzelewski\Models\User;
use modzelewski\Models\Users;
use Smsapi\Client\Curl\SmsapiHttpClient;
use Smsapi\Client\Feature\Sms\Bag\SendSmssBag;

require_once(dirname(__DIR__, 1) . '/vendor/tecnickcom/tcpdf/tcpdf.php');

class BackendConfigurator
{
	public function adminMenu()
	{
		add_menu_page('Szkolenia', 'Szkolenia', 'configurator', 'configurator', [$this, 'getList'], 'dashicons-admin-generic');
		add_submenu_page('', 'Lista miejsc', 'Lista miejsc', 'configurator', 'training-places', [$this, 'trainingPlaces']);
		add_submenu_page('', 'Szczegóły', 'Szczegóły', 'configurator', 'training-details', [$this, 'trainingDetails']);
		add_submenu_page('', 'Edycja użytkownika', 'Edycja użytkownika', 'configurator', 'customer-details', [$this, 'customerEdit']);
	}

	public function getList(): void
	{

		$args = array(
			'post_type' => 'product',
			'posts_per_page' => 1000,
		);

		if (isset($_POST['send_sms'])) {
			$usersManager = new Users();
			$usersPhoneNumbers = $usersManager->getUsersPhoneData(implode(',', array_keys($_POST['training'])));

			$text = $_POST['sms_text'];

			$client = new SmsapiHttpClient();
			$apiToken = 'GKtHacMUACJ0QGNdDUdEASCqt6YmIiZsSXWYRaR3';
			$service = $client->smsapiPlService($apiToken);

			$service->smsFeature()->sendSmss(SendSmssBag::withMessage($usersPhoneNumbers, $text));
		}

		if (isset($_POST['save_csv'])) {
			$this->getCsvHeaders('lista_wszystkich_szkoleń.csv');
			$this->exportTrainings();
			die();
		}

		$addTrainings = new \WP_Query($args);

		$trainings = [];
		foreach ($addTrainings->posts as $training) {
			if (!empty(get_field('is_training', $training->ID))) {
				$trainings[] = $training;
			}
		}

		$userManager = new User();

		if (!$userManager->isAdmin()) {
			$trainingsManager = new Trainings();
			$trainings = $trainingsManager->hasManagerRight();
		}

		include_once $_SERVER['DOCUMENT_ROOT'] . '/wp-content/plugins/modzelewski/templates/admin/dashboard.php';

		wp_reset_query();
	}

	//  public function trainingPlaces(): void {
	//
	//      $productID = (int) $_GET['training-id'];
	//
	//      $product = wc_get_product($productID);
	//
	//      $usersManager = new Users();
	//
	//      if(isset($_POST['add_manager'])) {
	//          $managers = [];
	//          if(isset($_POST['managers'])) {
	//              $managers = $_POST['managers'];
	//          }
	//          $usersManager->addManagers($managers, $productID);
	//      }
	//
	//      $trainingsManager = new Trainings();
	//      $TrainingsList = $trainingsManager->getList($productID);
	//
	//      $managers = $usersManager->getManagers();
	//      $assignedManagers = $usersManager->getManagersByTraining($productID);
	//
	//      $usersManager = new User();
	//
	//      include_once $_SERVER['DOCUMENT_ROOT'] . '/wp-content/plugins/modzelewski/templates/admin/training-places.php';
	//  }

	public function trainingDetails(): void
	{

		$productID = (int) $_GET['training-id'];

		$trainingModel = new Training();
		$product = wc_get_product($productID);

		$usersManager = new Users();
		$userManager = new User();

		if (isset($_POST['add_manager'])) {
			$managers = [];
			if (isset($_POST['managers'])) {
				$managers = $_POST['managers'];
			}
			$usersManager->addManagers($managers, $productID);
		}

		$managers = $usersManager->getManagers();
		$assignedManagers = $usersManager->getManagersByTraining($productID);

		$productManager = new Product();

		if (isset($_POST['is_active'])) {
			$isActive = 0;
			if (isset($_POST['active'])) {
				$isActive = 1;
			}
			$productManager->setActive($isActive, $productID);
		}

		if (isset($_POST['video_end_date_button'])) {
			$productManager->setVideoMaterialEndDate($productID, $_POST['video_end_date']);
		}

		if (isset($_POST['add_zoom'])) {
			$productManager->addZoom($_POST['zoom'], $productID);
		}

		if (isset($_POST['send_sms'])) {

			$text = $_POST['sms_text'];
			$trainingUsers = $trainingModel->getUsersTraining($productID);

			$usersPhoneNumbers = [];
			foreach ($trainingUsers as $user) {
				$usersPhoneNumbers[] = $user->phone;
			}

			$client = new SmsapiHttpClient();
			$apiToken = 'GKtHacMUACJ0QGNdDUdEASCqt6YmIiZsSXWYRaR3';
			$service = $client->smsapiPlService($apiToken);

			$service->smsFeature()->sendSmss(SendSmssBag::withMessage($usersPhoneNumbers, $text));
		}

		if (isset($_POST['add_materials'])) {

			$attachment_id = [];
			if (!empty($_FILES)) {
				foreach ($_FILES as $file) {
					if (is_array($file)) {
						$fileUploader = new FileUploader();
						$attachment_id = $fileUploader->upload($file);
					}
				}
			}

			$trainingModel->addMaterial((int) $attachment_id, $productID);
		}

		if (isset($_POST['add_materials_video'])) {

			$attachment_id = [];
			if (!empty($_FILES)) {
				foreach ($_FILES as $file) {
					if (is_array($file)) {
						$fileUploader = new FileUploader();
						$attachment_id = $fileUploader->upload($file);
					}
				}
			}

			$trainingModel->addMaterialVideo((int) $attachment_id, $productID);
		}

		if (isset($_POST['email_training_users'])) {
			$trainingUsers = $trainingModel->getUsersTraining($productID);

			$message = $_POST['email_content'];

			$usersManager = new Users();
			$usersManager->sendEmail($productID, $trainingUsers, $message);
		}

		if (isset($_GET['delete-id'])) {
			$trainingModel->deleteUser((int) $_GET['delete-id']);
		}

		$userManager = new User();

		if (isset($_POST['add_user'])) {
			$username = $_POST['name'];
			$email = $_POST['email'];
			$phone = $_POST['phone'];

			$userManager->create($username, $email);
			$userManager->addToTraining($productID, $username, $email, $phone);
		}

		if (isset($_POST['save_csv'])) {
			$this->getCsvHeaders(get_the_title($productID) . '_lista_uczestnikow.csv');
			$this->exportTraining($productID);
			die();
		}

		if (isset($_POST['generate_pdf'])) {

			$trainingManager = new Training();
			$users = $trainingManager->getUsersTraining($productID);

			$currentTraining = get_field('dane_szkolenia', $productID);
			$startDate = $currentTraining['data_rozpoczecia'];
			$endDate = $currentTraining['data_zakonczenia'];
			$trainingPlace = $currentTraining["miejsce_szkolenia"]->post_title;

			$managers = $usersManager->getManagers();
			$assignedManagers = $usersManager->getManagersByTraining($productID);
			foreach ($assignedManagers as $key => $managerID) {
				$managerData = get_userdata($managerID);
			}

			$number = 1;
			foreach ($users as $user) {
				$pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);

				$pdf->SetPrintHeader(false);
				$pdf->SetPrintFooter(false);

				$pdf->AddPage();

				$basePath = plugin_dir_path(__DIR__);
				$backgroundImagePath = $basePath . 'assets/gfx/certyfikat.jpg';
				$pdf->Image($backgroundImagePath, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);

				$pdf->SetFont('helvetica', '', 12);

				$pageWidth = $pdf->getPageWidth();
				$x = ($pageWidth / 2);

				$pdf->SetXY($x, 50);
				$pdf->Write(0, $user->username);

				$pdf->SetXY($x, 80);
				$pdf->Write(0, get_the_title($productID));

				$pdf->SetXY($x, 90);
				$pdf->Write(0, $startDate);
				$pdf->SetXY($x + 25, 90);
				$pdf->Write(0, $endDate);

				$pdf->SetXY($x, 100);
				$pdf->Write(0, $trainingPlace);

				$spaceOffsetForNextManager = 0;
				foreach ($assignedManagers as $key => $managerID) {
					$managerData = get_userdata($managerID);
					$pdf->SetXY($x, 130 + $spaceOffsetForNextManager);
					$pdf->Write(0, $managerData->display_name);
					$spaceOffsetForNextManager += 10;
				}

				$pdf->SetXY($x, 120);
				$pdf->Write(0, date('Y-m-d' . '/' . $number));

				$uploadData = wp_upload_dir();
				$currentUserdata = get_user_by('email', $user->email);

				$filePath = $uploadData['path'] . '/certyfikaty/' . $currentUserdata->ID . '_ ' . $productID . '_certyfikat.pdf'; // Update this with the desired path
				$pdf->Output($filePath, 'F');
			}
			echo 'PDF generated and saved.';
		}

		$trainingUsers = $trainingModel->getUsersTraining($productID);
		$zoom = $productManager->getZoom($productID);
		$materials = $productManager->getMaterials($productID);
		if ($materials) {
			$materials = unserialize($materials);
		}
		$materialsVideo = $productManager->getMaterialsVideo($productID);
		$isActive = $productManager->isActive($productID);
		$videoMaterialEndDate = $productManager->getVideoMaterialEndDate($productID);

		include_once dirname(__DIR__, 1) . '/templates/admin/training-details.php';
	}

	public function customerEdit()
	{
		$productID = (int) $_GET['training-id'];
		$userID = (int) $_GET['customer-id'];

		$userManager = new User();

		$userDetails = $userManager->getDetails($userID);





		if (isset($_POST['add_certificate'])) {
			if (!empty($_FILES)) {
				foreach ($_FILES as $file) {
					if (is_array($file)) {
						$fileUploader = new FileUploader();
						$attachment_id = $fileUploader->upload($file);
					}
				}
			}
			$userManager->addCertificate((int) $attachment_id, $_POST['description'], $userID);
		}

		$userDetails = $userManager->getDetails($userID);

		$trainingsManager = new Trainings();

		$userTrainings = $trainingsManager->getTrainingsByUserEmail($userDetails->email);

		include_once dirname(__DIR__, 1) . '/templates/admin/customer-details.php';
	}

	private function getCsvHeaders($filename)
	{
		// disable caching
		$now = gmdate("D, d M Y H:i:s");
		header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
		header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
		header("Last-Modified: {$now} GMT");

		// force download
		header("Content-Type: application/force-download");
		header("Content-Type: application/octet-stream");
		header("Content-Type: application/download");

		// disposition / encoding on response body
		header("Content-Disposition: attachment;filename={$filename}");
		header("Content-Transfer-Encoding: binary");

		header('Content-type: text/csv; charset=UTF-8');
	}

	public function exportTrainings()
	{

		$trainingsManager = new Trainings();
		$trainings = $trainingsManager->getAll();

		ob_clean();
		ob_start();
		$csv = fopen('php://output', 'w');
		fputs($csv, "\xEF\xBB\xBF");

		fputcsv($csv, array(
			'miejsce',
			'nazwa szkolenia',
			'nazwa uczestnika',
			'email',
			'telefon',
			'dodatkowe informacje',
		), ';');


		foreach ($trainings as $training) {
			$currentTraining = get_field('dane_szkolenia', $training->product_id);
			fputcsv(
				$csv,
				array(
					$currentTraining["miejsce_szkolenia"]->post_title,
					$this->cleanText(get_the_title($training->product_id)),
					$this->cleanText($training->username),
					$this->cleanText($training->email),
					$this->cleanText($training->phone),
					$this->cleanText($training->extra_text),
				),
				';'
			);
		}

		fclose($csv);

		echo ob_get_clean();

		exit();
	}

	public function exportTraining(int $productID)
	{

		$trainingManager = new Training();
		$trainings = $trainingManager->getUsersTraining($productID);

		ob_clean();
		ob_start();
		$csv = fopen('php://output', 'w');

		fputs($csv, "\xEF\xBB\xBF");

		fputcsv($csv, array(
			'nazwa uczestnika',
			'email',
			'telefon',
			'dodatkowe informacje',
		), ';');


		foreach ($trainings as $training) {
			fputcsv(
				$csv,
				array(
					$this->cleanText($training->username),
					$this->cleanText($training->email),
					$this->cleanText($training->phone),
					$this->cleanText($training->extra_text),
				),
				';'
			);
		}

		fclose($csv);

		echo ob_get_clean();

		exit();
	}

	private function cleanText($text)
	{
		if (!$text) {
			$text = ' ';
		}
		$search = array(
			" \r\n",
			"\r\n",
			" \n",
			"\n",
			";"
		);
		$replace = array(
			' ',
			' ',
			' ',
			' ',
			', '
		);
		return str_replace($search, $replace, $text);
	}
}
