<?php

namespace modzelewski\Models;

class Users
{

	public function getUsersPhoneNumber(): array
	{
		global $wpdb;

		return $wpdb->get_col("SELECT phone FROM wp_trainings_users GROUP BY phone");
	}

    public function getUsersPhoneData(string $productIDs): array
    {
        global $wpdb;

        return $wpdb->get_results("SELECT phone FROM wp_trainings_users WHERE product_id IN($productIDs) GROUP BY phone");
    }

	public function sendEmail(int $productID, array $trainingUsers, string $message)
	{
		ob_start();
		require($_SERVER['DOCUMENT_ROOT'] . '/wp-content/plugins/modzelewski/templates/email/training_users_info.php');
		$emailContent = ob_get_contents();
		ob_clean();


		$subject = 'Informacja dotycząca szkolenia: ' . get_the_title($productID);
		$headers = array(
			"Content-Type: text/html; charset=UTF-8",
			"From: ISP Modzelewski <" . get_option('admin_email') . ">\n"
		);

		foreach ($trainingUsers as $user) {
			wp_mail($user->email, $subject, $emailContent, $headers);
		}
	}

	public function getManagers(): array
	{
		return get_users([
			'role' => 'manager',
			'orderby' => 'user_nickname',
			'order' => 'ASC'
		]);
	}

	public function addManagers(array $managers, int $trainingID): void
	{
		global $wpdb;

		$wpdb->delete(
			'wp_training_manager',
			[
				'training_id' => $trainingID
			]
		);

		foreach ($managers as $ID => $manager) {
			$wpdb->insert(
				'wp_training_manager',
				[
					'training_id' => $trainingID,
					'user_id' => $ID
				]
			);
		}
	}

	public function getManagersByTraining(int $trainingID): array
	{
		global $wpdb;

		return $wpdb->get_col("SELECT user_id FROM wp_training_manager WHERE training_id = $trainingID");
	}
}