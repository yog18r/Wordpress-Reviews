/**
 * Wholefeed Customer Reviews: the Google import preview. Each row's choice
 * is collected into one field when the form is sent.
 */
( function () {
	var form = document.getElementById( 'if-google-apply-form' );
	if ( ! form ) {
		return;
	}
	var selects = form.querySelectorAll( '.if-google-decision' );
	var notChosen = form.getAttribute( 'data-not-chosen' );
	Array.prototype.forEach.call( selects, function ( select ) {
		select.setAttribute( 'data-initial', select.value );
		var other = select.parentNode.querySelector( '.if-google-link-other' );
		var showOther;
		if ( other ) {
			// The browser's own validation asks for a review when the box
			// is showing. It is off while hidden, whatever was typed in
			// it: a hidden field that fails validation would block the
			// form without saying why.
			showOther = function () {
				other.hidden = select.value !== 'other';
				other.disabled = other.hidden;
				other.required = ! other.hidden;
				other.setCustomValidity( '' );
			};
			showOther();
			other.pattern = '.*#\\d+\\s*';
			other.addEventListener( 'input', function () {
				other.setCustomValidity( '' );
			} );
			other.addEventListener( 'invalid', function () {
				other.setCustomValidity( notChosen );
			} );
		}
		select.addEventListener( 'change', function () {
			if ( other ) {
				showOther();
				if ( ! other.hidden ) {
					other.focus();
				}
			}
		} );
	} );
	form.addEventListener( 'submit', function ( event ) {
		var decisions = {};
		var missing = null;
		Array.prototype.forEach.call( selects, function ( select ) {
			var value = select.value;
			if ( value === 'other' ) {
				var other = select.parentNode.querySelector( '.if-google-link-other' );
				var match = other ? /#(\d+)\s*$/.exec( other.value ) : null;
				if ( ! match ) {
					missing = missing || other;
					return;
				}
				value = 'link:' + match[1];
			}
			// Only choices that differ from the proposal are sent.
			if ( value !== select.getAttribute( 'data-initial' ) ) {
				decisions[ select.getAttribute( 'data-review-id' ) ] = value;
			}
		} );
		if ( missing ) {
			// Browsers that skipped validation: report it the same way.
			event.preventDefault();
			missing.setCustomValidity( notChosen );
			missing.reportValidity();
			return;
		}
		document.getElementById( 'if-google-decisions' ).value = JSON.stringify( decisions );
	} );
} )();
