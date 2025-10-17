<?php

namespace modzelewski\Controllers;

class FrontendConfigurator
{
    public function loadConfigurator(): string
    {
		ob_start();
        require $_SERVER['DOCUMENT_ROOT'] . '/wp-content/plugins/modzelewski/templates/configurator.php';
	    $message = ob_get_contents();
	    ob_clean();

		return $message;
    }
}