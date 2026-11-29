<?php

if( isset( $_POST[ 'Upload' ] ) ) {
	$uploaded_name = $_FILES[ 'uploaded' ][ 'name' ];
	$uploaded_tmp  = $_FILES[ 'uploaded' ][ 'tmp_name' ];
	$uploaded_ext  = strtolower( substr( $uploaded_name, strrpos( $uploaded_name, '.' ) + 1 ) );

	$target_path  = DVWA_WEB_PAGE_TO_ROOT . "hackable/uploads/";
	$target_path .= basename( $uploaded_name );

	// Whitelist: solo imagenes y que sean imagenes reales (getimagesize)
	if( ( $uploaded_ext == 'jpg' || $uploaded_ext == 'jpeg' || $uploaded_ext == 'png' || $uploaded_ext == 'gif' )
		&& getimagesize( $uploaded_tmp ) ) {
		if( move_uploaded_file( $uploaded_tmp, $target_path ) ) {
			$html .= "<pre>{$target_path} succesfully uploaded!</pre>";
		}
		else {
			$html .= '<pre>Your image was not uploaded.</pre>';
		}
	}
	else {
		$html .= '<pre>Solo se permiten imagenes (jpg, jpeg, png, gif).</pre>';
	}
}

?>
