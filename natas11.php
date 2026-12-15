<?php
	$encodedSecret = "EGAgHwQ1IxYYMSQYGSZxTUksPFVHYDEQCC0/GBlgaVVIJDURDSQ1VRY=";
	$defaultdata = array("showpassword"=>"no", "bgcolor"=>"#ffffff");
	$dataCrack = array("showpassword"=>"yes","bgcolor"=>"#ffffff");

	function xor_encrypt($in, $Key) {
		$key = $Key;
		$text = $in;
		$outText = '';

		// Iterate through each character
		for($i=0;$i<strlen($text);$i++) {
		$outText .= $text[$i] ^ $key[$i % strlen($key)];
		}

		return $outText;
	}
	function decodeSecret($encondedsecret, $key) {
		return xor_encrypt(base64_decode($encondedsecret), json_encode($key));
	}

	function codeSecretCookie($json, $key) {
		return base64_encode(xor_encrypt(json_encode($json), $key));
	}

	
	#print decodeSecret($encodedSecret, $defaultdata);
	print codeSecretCookie($dataCrack, 'kBSw');
?>