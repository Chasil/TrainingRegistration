<?php

namespace modzelewski\Models;

use function modzelewski\Controllers\email_exists;
use function modzelewski\Controllers\wp_create_user;
use function modzelewski\Controllers\wp_generate_password;
use function modzelewski\Controllers\wp_new_user_notification;

class User
{

	/**
	 * @param string $username
	 * @param string $email
	 *
	 * @return void
	 */
	public function create(string $username, string $email): void
	{
		$random_password = \wp_generate_password(12, false);

		if (!\email_exists($email)) {
			$userID = \wp_create_user($username, $random_password, $email);
			$user = new \WP_User($userID);
			$user->set_Role('customer');
			\wp_new_user_notification($userID, $random_password);
		}
	}

	public function addToTraining(int $productID, string $username, string $email, string $phone): void
	{
		global $wpdb;

		$wpdb->insert(
			'wp_trainings_users',
			array(
				'product_id' => $productID,
				'username' => $username,
				'email' => $email,
				'phone' => $phone,
			)
		);
	}

	public function getDetails(int $userID): object
	{
		global $wpdb;

		return $wpdb->get_row("SELECT * FROM wp_trainings_users 
                WHERE id = $userID");
	}

	public function addCertificate(int $certificate, string $certificateDescription, int $userID): void
	{
		global $wpdb;

		$wpdb->update(
			'wp_trainings_users',
			array(
				'certificate' => $certificate,
				'certificate_description' => $certificateDescription
			),
			array(
				'id' => $userID
			)
		);
	}

	public function getTrainings(int $userID): array
	{
		global $wpdb;

		$userData = get_userdata($userID);

		$query = $wpdb->prepare("SELECT * FROM wp_trainings_users WHERE email = '%s' GROUP BY product_id", $userData->user_email);

		return $wpdb->get_results($query);
	}

	public function addManagerRole(): void
	{
		remove_role('manager');

		add_role(
			'manager',
			'Manager',
			[
				'read' => true,
				'view_admin_dashboard' => true,
				'level_0' => true,
				'configurator' => true
			]
		);

		global $wp_roles;
		$role = get_role('manager');
		$role->add_cap('configurator');
		$role->add_cap('configurator');
		$role = get_role('administrator');
		$role->add_cap('configurator');
		$role->add_cap('configurator');
	}

	public function isAdmin(): bool
	{
		$user = new \WP_User(get_current_user_id());

		if (!empty($user->roles) && is_array($user->roles)) {
			if (in_array('administrator', $user->roles)) {
				return true;
			}
		}

		return false;
	}

	public function emailManager(array $managersIDs): void
	{
		ob_start();
		require($_SERVER['DOCUMENT_ROOT'] . '/wp-content/plugins/modzelewski/templates/email/email_manager.php');
		$emailContent = ob_get_contents();
		ob_clean();

		$subject = 'Nowi uczestnicy szkolenia.';
		$headers = array(
			"Content-Type: text/html; charset=UTF-8",
			"From: ISP Modzelewski <" . get_option('admin_email') . ">\n"
		);

		foreach ($managersIDs as $key => $managerID) {
			$user = new \WP_User($managerID);
			wp_mail($user->user_email, $subject, $emailContent, $headers);
		}
	}
}