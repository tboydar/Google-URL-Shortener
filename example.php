<?php
	require_once("GoogleURL.php");
	$url = new GoogleURL('REMOVED_LEAKED_GOOGLE_API_KEY_000000000');
	echo $url->shorten("http://support.mozilla.com/en-US/kb/Keyboard%20shortcuts"), '<br/>';
	echo $url->expand($url->shorten("http://support.mozilla.com/en-US/kb/Keyboard%20shortcuts")),'<br/>';
	echo $url->getLongUrlCliks(), "<br/>";
	echo $url->getShortUrlClicks(), "<br/>";

?>