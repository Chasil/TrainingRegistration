<?php

namespace modzelewski\Controllers;

use modzelewski\Models\User;
use modzelewski\Models\Users;

class CheckoutExtraFields
{

	/**
	 * @param $checkout
	 *
	 * @return array
	 */
	public function displayUserDataExtraFieldsOnCheckout($checkout): void
	{

		$cart = new Cart();
		$orderDetails = $cart->getOrderDetails();

		if (get_field('is_training', $orderDetails['productID']) && !empty(get_field('is_training', $orderDetails['productID']))) {

			$usersAmount = $orderDetails['trainingsUsersAmount'];

			$_SESSION['productID'] = $orderDetails['productID'];
			$_SESSION['variationID'] = $orderDetails['variationID'];
			$_SESSION['trainingPlace'] = $orderDetails['trainingPlace'];

			echo '<h3>Uczestnicy szkolenia</h3>';

			for ($i = 1; $i <= $usersAmount; $i++) {

				echo '<div class="training-user-wrapper">';

				echo '<h4><span>' . $i . '</span> Uczestnik</h4>';

				echo '<div id="training_users_extra_field">';
				woocommerce_form_field('szkolenie_nazwa_uczestnika_' . $i, array(
					'type'        => 'text',
					'class'       => array('form-row-wide'),
					'label'       => __('Imię i nazwisko '),
					'required'    => true,
				), '');
				echo '</div>';

				echo '<div id="training_users_extra_field">';
				woocommerce_form_field('szkolenie_email_uczestnika_' . $i, array(
					'type'        => 'email',
					'class'       => array('form-row-wide'),
					'label'       => __('Adres e-mail'),
					'required'    => true,
				), '');
				echo '</div>';

				echo '<div id="training_users_extra_field">';
				woocommerce_form_field('szkolenie_telefon_uczestnika_' . $i, array(
					'type'        => 'text',
					'class'       => array('form-row-wide'),
					'label'       => __('Numer telefonu'),
					'required'    => true,
				), '');
				echo '</div>';

				echo '<div id="training_users_extra_text_field">';
				woocommerce_form_field('szkolenie_extra_text_uczestnika_' . $i, array(
					'type'        => 'textarea',
					'class'       => array('form-row-wide'),
					'label'       => __('Pytania do szkolenia'),
					'placeholder' => __('Każdy uczestnik ma prawo do zadania jednego pytania (max. 200 znaków) dotyczącego problematyki szkolenia, które zotanie omówione przez wykładowcę w trakcie szkolenia.'),
				), '');
				echo '</div>';

				echo '</div>';
			}
		}
	}

	/**
	 * @return void
	 */
	public function validateUserDataExtraFieldsOnCheckout()
	{
		foreach ($_POST as $key => $value) {
			if (str_starts_with($key, 'szkolenie_') && !$_POST[$key] && (!str_contains($key, 'extra_text'))) {
				$lastMarkPos = strrchr($key, '_');
				$currentNumber = str_replace('_', '', $lastMarkPos);

				if (str_contains($key, 'nazwa')) {
					wc_add_notice(__('<strong>Imię i nazwisko uczestnika ' .  $currentNumber . '</strong> jest wymaganym polem.'), 'error');
				}
				if (str_contains($key, 'email')) {
					wc_add_notice(__('<strong>Adres e-mail uczestnika ' .  $currentNumber . '</strong> jest wymaganym polem.'), 'error');
				}
				if (str_contains($key, 'telefon')) {
					wc_add_notice(__('<strong>Numer telefonu uczestnika ' .  $currentNumber . '</strong> jest wymaganym polem.'), 'error');
				}
			}
		}
	}

	/**
	 * @param $order_id
	 *
	 * @return void
	 */
	public function saveUserDataExtraFields($order_id): void
	{

		$username = '';
		$users = [];
		foreach ($_POST as $key => $value) {

			if (str_starts_with($key, 'szkolenie_')) {
				$lastMarkPos = strrchr($key, '_');
				$currentNumber = str_replace('_', '', $lastMarkPos);

				update_post_meta($order_id, $key, sanitize_text_field($value));

				if (str_contains($key, 'nazwa')) {
					$username = $value;
					$users[$currentNumber]['name'] = $value;
				}

				if (str_contains($key, 'email') && $username !== '') {
					$userManager = new User();
					$userManager->create($username, $value);
					$users[$currentNumber]['email'] = $value;
				}

				if (str_contains($key, 'telefon')) {
					$users[$currentNumber]['phone'] = $value;
				}

				if (str_contains($key, 'extra_text')) {
					$users[$currentNumber]['extra_text'] = $value;
				}
			}
		}

		$orderManager = new Order();
		$orderManager->saveDetails($_SESSION['productID'], $_SESSION['variationID'], $_SESSION['trainingPlace'], $users);

		$usersManager = new Users();
		$managersIDs = $usersManager->getManagersByTraining($_SESSION['productID']);

		$userManager = new User();
		$userManager->emailManager($managersIDs);
	}

	/**
	 * @param $order
	 *
	 * @return void
	 */
	public function displayUserDataExtraFields($order): void
	{

		$prefix = 'szkolenie_';

		$orderManager = new Order();
		$trainingMetaFields = $orderManager->getMetaFieldsByPrefix($prefix, $_GET['post']);

		echo '<div class="training-user-fields">';
		foreach ($trainingMetaFields as $key => $value) {
			echo '<p><strong>' . $value->meta_key . '</strong>: ' . esc_html($value->meta_value) . '</p>';
		}
		echo '</div>';
	}
}
