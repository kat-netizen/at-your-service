/* global wp */
( function() {
  const { registerBlockType } = wp.blocks;
  const el = wp.element.createElement;
  const __ = wp.i18n.__;

  registerBlockType( 'atys/service-title', {
    title: 'Service Title',
    icon: 'heading',
    category: 'theme',
    attributes: { level: { type: 'number', default: 1 } },
    supports: { html: false, align: [ 'wide', 'full' ] },
    edit: () => el('div', { className: 'components-placeholder' },
      el('div', { className: 'components-placeholder__label' }, __('Service Title', 'at-your-service')),
      el('p', null, __('Rendered on the front end', 'at-your-service'))
    ),
    save: () => null,
  } );
} )();
