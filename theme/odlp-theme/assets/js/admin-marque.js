/**
 * Choix du logo et des photos d'une marque dans la médiathèque WordPress.
 */
( function ( $ ) {
	'use strict';

	$( document ).on( 'click', '.odlp-media__pick', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.odlp-media' );
		var multiple = box.data( 'multiple' ) === 1 || box.data( 'multiple' ) === '1';
		var input = box.find( 'input[type=hidden]' );
		var preview = box.find( '.odlp-media__preview' );

		var frame = wp.media( {
			title: multiple ? 'Photos « En images »' : 'Logo de la marque',
			button: { text: 'Utiliser' },
			library: { type: 'image' },
			multiple: multiple ? 'add' : false
		} );

		frame.on( 'open', function () {
			var selection = frame.state().get( 'selection' );
			String( input.val() || '' ).split( ',' ).filter( Boolean ).forEach( function ( id ) {
				var attachment = wp.media.attachment( id );
				attachment.fetch();
				selection.add( attachment );
			} );
		} );

		frame.on( 'select', function () {
			var ids = [];
			preview.empty();
			frame.state().get( 'selection' ).each( function ( attachment ) {
				var data = attachment.toJSON();
				ids.push( data.id );
				var url = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
				preview.append( $( '<img>', { src: url, alt: '' } ) );
			} );
			input.val( ids.join( ',' ) );
		} );

		frame.open();
	} );

	$( document ).on( 'click', '.odlp-media__clear', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.odlp-media' );
		box.find( 'input[type=hidden]' ).val( '' );
		box.find( '.odlp-media__preview' ).empty();
	} );
} )( jQuery );
