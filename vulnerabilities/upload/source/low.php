<?php

if( isset( $_POST[ 'Upload' ] ) ) {
	// Where are we going to be writing to?
	$target_path  = DVWA_WEB_PAGE_TO_ROOT . "hackable/uploads/";
	$target_path .= basename( $_FILES[ 'uploaded' ][ 'name' ] );


	// Can we move the file to the upload folder?
	$uploaded_name = $_FILES[ 'uploaded' ][ 'name' ];
	$uploaded_ext  = strtolower( pathinfo( $uploaded_name, PATHINFO_EXTENSION ) );
	$uploaded_tmp  = $_FILES[ 'uploaded' ][ 'tmp_name' ];
	$uploaded_size = $_FILES[ 'uploaded' ][ 'size' ];

	$allowed_ext = array( 'jpg', 'jpeg', 'png', 'gif' );

	if ( ! in_array( $uploaded_ext, $allowed_ext ) ) {
		$html .= '<pre>Tipo de archivo no permitido. Solo se aceptan imagenes (jpg, jpeg, png, gif).</pre>';
	}
	elseif ( $uploaded_size > 100000 ) {
		$html .= '<pre>El archivo es demasiado grande.</pre>';
	}
	elseif ( @getimagesize( $uploaded_tmp ) === false ) {
		$html .= '<pre>El archivo no es una imagen valida.</pre>';
	}
	else {
		if( !move_uploaded_file( $uploaded_tmp, $target_path ) ) {
			$html .= '<pre>Your image was not uploaded.</pre>';
		}
		else {
			$html .= "<pre>{$target_path} succesfully uploaded!</pre>";
		}
	}
}

?>
