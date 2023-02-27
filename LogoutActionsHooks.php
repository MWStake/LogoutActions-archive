<?php

/**
 * All hooked functions used by LogoutActions
 * @ingroup Extensions
 * @author Josef Martiňák
 * @license MIT
  */

class LogoutActionsHooks {

	/**
	 * Run actions
	 * $user: the user object after logout (won't have name, ID, etc.)
	 * $inject_html: From 1.13, any HTML to inject after the logout success message.
	 * $old_name: From 1.13, (r35410) The text of the username that just logged out.
	 * @return Boolean: true
	 */
	public static function onUserLogoutComplete( &$user, &$inject_html, $old_name ) {

		$config = RequestContext::getMain()->getConfig();
		foreach($config->get("fireURL") as $url) {
			$ch = curl_init( $url );
        	curl_setopt( $ch, CURLOPT_RETURNTRANSFER, false );
        	curl_exec( $ch );
        	curl_close( $ch );
		}
		return true;
	}

}