/* PepePet Core admin: gallery media picker (vanilla JS on top of wp.media). */
( function () {
	var box = document.querySelector( '[data-pp-gallery-box]' );
	if ( ! box || ! window.wp || ! window.wp.media ) {
		return;
	}
	var input = box.querySelector( '[data-pp-gallery-input]' );
	var list = box.querySelector( '[data-pp-gallery-list]' );
	var addBtn = box.querySelector( '[data-pp-gallery-add]' );
	var frame = null;
	var items = [];

	Array.prototype.forEach.call( list.querySelectorAll( 'li' ), function ( li ) {
		items.push( { id: String( li.getAttribute( 'data-id' ) ), thumb: li.getAttribute( 'data-thumb' ) } );
	} );

	function sync() {
		input.value = items.map( function ( item ) {
			return item.id;
		} ).join( ',' );
	}

	function render() {
		list.innerHTML = '';
		items.forEach( function ( item ) {
			var li = document.createElement( 'li' );
			li.className = 'pp-gallery-admin__item';
			var img = document.createElement( 'img' );
			img.src = item.thumb;
			img.alt = '';
			var btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'pp-gallery-admin__remove';
			btn.setAttribute( 'aria-label', 'حذف تصویر' );
			btn.textContent = '×';
			btn.addEventListener( 'click', function () {
				items = items.filter( function ( it ) {
					return it.id !== item.id;
				} );
				sync();
				render();
			} );
			li.appendChild( img );
			li.appendChild( btn );
			list.appendChild( li );
		} );
	}

	addBtn.addEventListener( 'click', function ( event ) {
		event.preventDefault();
		if ( ! frame ) {
			frame = window.wp.media( {
				title: 'انتخاب تصاویر گالری',
				button: { text: 'افزودن به گالری' },
				library: { type: 'image' },
				multiple: true
			} );
			frame.on( 'select', function () {
				var selection = frame.state().get( 'selection' ).toJSON();
				selection.forEach( function ( att ) {
					var id = String( att.id );
					if ( items.some( function ( it ) { return it.id === id; } ) ) {
						return;
					}
					var thumb = att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url;
					items.push( { id: id, thumb: thumb } );
				} );
				sync();
				render();
			} );
		}
		frame.open();
	} );

	render();
}() );
