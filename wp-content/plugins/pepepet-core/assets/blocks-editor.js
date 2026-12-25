/* PepePet Core blocks: editor registration.
 * All blocks are dynamic (rendered in PHP), so the editor shows a labelled placeholder.
 * No build step is needed.
 */
( function ( wp ) {
	if ( ! wp || ! wp.blocks || ! wp.element ) {
		return;
	}
	var el = wp.element.createElement;
	var blocks = window.pepepetBlocks || [];

	blocks.forEach( function ( block ) {
		wp.blocks.registerBlockType( block.name, {
			apiVersion: 3,
			title: block.title,
			icon: block.icon || 'admin-generic',
			category: 'pepepet',
			edit: function () {
				return el(
					'div',
					{ className: 'pp-block-placeholder' },
					el( 'strong', null, block.title ),
					el( 'p', null, block.description || '' )
				);
			},
			save: function () {
				return null;
			}
		} );
	} );
}( window.wp ) );
