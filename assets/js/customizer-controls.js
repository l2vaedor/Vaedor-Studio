/**
 * Customizer → List columns: the browser's range slider shows no value, so print it
 * after the label.
 */
((api) => {
	'use strict';

	['desktop', 'tablet', 'mobile'].forEach((device) => {
		api.control(`vaedor_grid_posts_${device}`, (control) => {
			control.deferred.embedded.done(() => {
				const output = document.createElement('output');
				const show = (value) => { output.textContent = `: ${value}`; };
				control.container.find('.customize-control-title').append(output);
				show(control.setting());
				control.setting.bind(show);
			});
		});
	});
})(window.wp.customize);
