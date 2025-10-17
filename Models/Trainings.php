<?php

namespace modzelewski\Models;

class Trainings {

	public function getAll(): array
	{
		global $wpdb;

		return $wpdb->get_results("SELECT * FROM wp_trainings_users");
	}

	public function getList(int $productID): array
	{
		global $wpdb;

		$query = $wpdb->prepare("SELECT *, count(id) as count FROM wp_trainings_users
								WHERE product_id = %s
								GROUP BY product_id", $productID);

		return $wpdb->get_results($query);
	}

	public function getTrainingsByUser(int $userID): array
	{
		global $wpdb;

		return $wpdb->get_col("SELECT training_id FROM wp_training_manager WHERE user_id = $userID");
	}

	public function hasManagerRight(): ?\WP_Query
	{
		$managerTrainings = $this->getTrainingsByUser(get_current_user_id());
		if(empty($managerTrainings)) {
			$managerTrainings = [0];
		}

		return new \WP_Query( [
			'post_type'      => 'product',
			'posts_per_page' => -1 ,
			'post__in' => $managerTrainings
		] );

	}

    public function getTrainingsByUserEmail(string $userEmail): array
    {
        global $wpdb;

        return $wpdb->get_col("SELECT product_id FROM wp_trainings_users WHERE email = '$userEmail' GROUP BY product_id");
    }
}