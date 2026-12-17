(function () {
	'use strict';

	var siteKey = '6LetdmgtAAAAAObGZ8nYrvrFQyVda4uB5Rr92p0L';

	var form = document.querySelector('.quote-form-box form');
	var tokenField = document.getElementById('recaptchaResponse');

	if (!form || !tokenField) {
		return;
	}

	var submitting = false;

	form.addEventListener('submit', function (event) {
		if (submitting) {
			return;
		}

		event.preventDefault();

		if (typeof grecaptcha === 'undefined') {
			window.alert('Captcha could not be loaded. Please refresh the page and try again.');
			return;
		}

		grecaptcha.ready(function () {
			grecaptcha.execute(siteKey, { action: 'quote_form' }).then(function (token) {
				tokenField.value = token;
				submitting = true;
				form.submit();
			}).catch(function () {
				window.alert('Captcha verification failed. Please refresh the page and try again.');
			});
		});
	});
})();
