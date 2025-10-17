<?php

namespace modzelewski\Models;

class Training
{

	public function getUsersTraining(int $productID): array
	{
		global $wpdb;

		return $wpdb->get_results("SELECT * FROM wp_trainings_users
									WHERE product_id = $productID");
	}

	//	public function getVariantName( int $variantID ): string {
//		$meta = get_post_meta( $variantID, 'attribute_pa_miejsce-i-termin', true );
//		$term = get_term_by( 'slug', $meta, 'pa_miejsce-i-termin' );
//
//		return $term->name;
//	}






	public function deleteUser(int $userID): void
	{
		global $wpdb;

		$wpdb->delete(
			'wp_trainings_users',
			array(
				'id' => $userID
			),
			array(
				'%d'
			)
		);
	}

	public function addMaterial(int $material, int $productID): void
	{
		global $wpdb;

		$currentMaterials = $this->getMaterials($productID);
		$unserializedMaterials = unserialize($currentMaterials);
		$unserializedMaterials[] = $material;

		$wpdb->update(
			'wp_trainings_users',
			array(
				'material' => serialize($unserializedMaterials),
			),
			array(
				'product_id' => $productID
			)
		);
	}

	public function addMaterialVideo(int $material, int $productID): void
	{
		global $wpdb;

		$wpdb->insert(
			'wp_training_material_video',
			array(
				'product_id' => $productID,
				'material' => $material,
			)
		);
	}


	private function getMaterials(int $productID)
	{
		global $wpdb;

		return $wpdb->get_var("SELECT material FROM wp_trainings_users 
                WHERE product_id = $productID
                GROUP BY product_id");
	}

	public function removeMaterial(): void
	{
		global $wpdb;

		$materialID = $_POST['materialID'];
		$productID = $_POST['productID'];

		$currentMaterials = $this->getMaterials($productID);

		$unserializedMaterials = unserialize($currentMaterials);
		if (($key = array_search($materialID, $unserializedMaterials)) !== false) {
			unset($unserializedMaterials[$key]);
		}

		$wpdb->update(
			'wp_trainings_users',
			array(
				'material' => serialize($unserializedMaterials),
			),
			array(
				'product_id' => $productID,
			)
		);

		echo json_encode(['status' => true]);
		die();
	}

	public function removeMaterialVideo(): void
	{
		global $wpdb;

		$materialID = $_POST['materialID'];

		$wpdb->delete(
			'wp_training_material_video',
			array(
				'material' => $materialID,
			),
		);

		echo json_encode(['status' => true]);
		die();
	}

	public function getVideoMaterials(int $productID): ?array
	{
		global $wpdb;

		return $wpdb->get_results("SELECT * FROM wp_training_material_video
									WHERE product_id = $productID");
	}
}