// Toggle field visibility.
( function () {
	var main = document.getElementById( 'enable_custom_dashboard' );
	var sub  = document.getElementById( 'enable_dashboard_tabs' );
	if ( ! main || ! sub ) {
		return;
	}
	var row = sub.closest( 'tr' );
	if ( ! row ) {
		return;
	}
	var update = function () {
		row.style.display = main.checked ? '' : 'none';
	};
	main.addEventListener( 'change', update );
	update();
} )();
