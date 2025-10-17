<?php

namespace modzelewski\Controllers;

class Order {

	/**
	 * @param string $prefix
	 * @param int $id
	 *
	 * @return array
	 */
	public function getMetaFieldsByPrefix(string $prefix, int $id): array
	{
		global $wpdb;

		$query = $wpdb->prepare("SELECT * FROM $wpdb->postmeta
		WHERE meta_key LIKE '%s'
		AND $wpdb->postmeta.post_id = '%d'", $prefix . '%', $id);

		return $wpdb->get_results($query);
	}

	public function saveDetails(int $productID, int $variantID, string $trainingName, array $users): void
	{
		global $wpdb;

		foreach($users as $user) {
			$wpdb->insert(
				'wp_trainings_users',
				array(
					'product_id' => $productID,
					'username'   => $user['name'],
					'email'      => $user['email'],
					'phone'      => $user['phone'],
					'extra_text' => $user['extra_text'],
				)
			);
		}
	}
}