<?php
/*
 * Plugin Name: Modzelewski Training Seller
 * Plugin URI:
 * Description: Training Seller
 * Version: 1.0.0
 * Requires at least: 6.0
 * Tested up to: 6.0
 * Domain Path: /i18n/languages/
 * Copyright: © 2023 Wiktor Śmiech.
 */

namespace modzelewski;

use modzelewski\Controllers\BackendConfigurator;
use modzelewski\Controllers\CheckoutExtraFields;
use modzelewski\Controllers\Order;
use modzelewski\Controllers\Product;
use modzelewski\Controllers\Table;
use modzelewski\Controllers\UserAccount;
use modzelewski\Models\Training;
use modzelewski\Models\User;

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

require __DIR__ . "/vendor/autoload.php";

class Modzelewski
{
	public function __construct()
	{
		$this->registerHooks();
	}

	public function registerHooks()
	{
		register_activation_hook(__FILE__, [new User(), 'addManagerRole']);
		add_action('init', [$this, 'start_session'], 1);
		add_action('wp_enqueue_scripts', [$this, 'scripts']);
		add_action('admin_enqueue_scripts', [$this, 'adminScripts']);
		add_filter('admin_menu', [new BackendConfigurator(), 'adminMenu']);
		add_action('woocommerce_after_checkout_billing_form', [new CheckoutExtraFields(), 'displayUserDataExtraFieldsOnCheckout']);
		add_action('woocommerce_checkout_process', [new CheckoutExtraFields(), 'validateUserDataExtraFieldsOnCheckout']);
		add_action('woocommerce_checkout_update_order_meta', [new CheckoutExtraFields(), 'saveUserDataExtraFields']);
		add_action('woocommerce_after_order_itemmeta', [new CheckoutExtraFields(), 'displayUserDataExtraFields']);
		add_filter('woocommerce_is_sold_individually', [new Product(), 'removeQuantityButton'], 10, 2);

		add_action('init', array(new UserAccount(), 'rewriteEndpoints'));
		add_filter('woocommerce_account_menu_items', [new UserAccount(), 'customMenu'], 99, 1);
		add_action('woocommerce_account_customer-certificates_endpoint', array(new UserAccount(), 'certificates'));
		add_action('woocommerce_account_customer-trainings_endpoint', array(new UserAccount(), 'trainings'));
		add_action('woocommerce_account_customer-materials_endpoint', array(new UserAccount(), 'materials'));

		add_action('admin_enqueue_scripts', [$this, 'demo_manage_admin_js']);

		add_action('wp_ajax_removeMaterial', [new Training(), 'removeMaterial']);
		add_action('wp_ajax_nopriv_removeMaterial', [new Training(), 'removeMaterial']);

		add_action('wp_ajax_removeMaterialVideo', [new Training(), 'removeMaterialVideo']);
		add_action('wp_ajax_nopriv_removeMaterialVideo', [new Training(), 'removeMaterialVideo']);
	}

	function demo_manage_admin_js()
	{
		wp_enqueue_editor();

		$theme_version = wp_get_theme()->get('Version');

		wp_register_script(
			'variations-editor',
			plugins_url('/modzelewski/assets/js/admin.js'),
			array('jquery', 'quicktags'),
			$theme_version,
			true
		);

		wp_enqueue_script('variations-editor');

		/**
		 * Example of adding a plugin to the WP JS editor
		 */
		wp_register_script(
			'tinymce_table_plugin',
			'/wp-includes/js/tinymce/plugins/wordpress/plugin.js',
			array('wp-tinymce-root'),
			$theme_version,
			true
		);

		wp_enqueue_script('tinymce_table_plugin');
	}

	public function scripts(): void
	{
		wp_enqueue_style('jquery-ui', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css');
		wp_enqueue_script('jquery-ui', 'https://code.jquery.com/ui/1.12.1/jquery-ui.js', array('jquery'));
		wp_enqueue_style('pf-css', plugins_url('/modzelewski/assets/css/modzelewski.css'));
		wp_enqueue_script('pf-js', plugins_url('/modzelewski/assets/js/modzelewski.js'), array('jquery'));
		wp_localize_script('pf-js', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
	}

	public function adminScripts(): void
	{
		wp_enqueue_script('admin-js', plugins_url('/modzelewski/assets/js/admin.js'), array('jquery', 'media-upload', 'thickbox'), '1.0.0', true);
		wp_localize_script('admin-js', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
		wp_enqueue_style('admin-styles', plugins_url('/modzelewski/assets/css/training-admin.css'));
	}

	function start_session()
	{
		if (!session_id()) {
			session_start();
		}
	}
}

new Modzelewski();