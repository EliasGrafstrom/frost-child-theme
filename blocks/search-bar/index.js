(function (wp) {
	var registerBlockType = wp.blocks.registerBlockType;
	var createElement = wp.element.createElement;
	var ServerSideRender = wp.serverSideRender;

	registerBlockType('frost-child-theme/search-bar', {
		edit: function () {
			return createElement(ServerSideRender, {
				block: 'frost-child-theme/search-bar',
			});
		},
		save: function () {
			return null;
		},
	});
})(window.wp);
