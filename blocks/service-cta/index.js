/* global wp */
( function() {
  const { registerBlockType } = wp.blocks;
  const el = wp.element.createElement;
  const __ = wp.i18n.__;

  registerBlockType( 'atys/service-cta', {
    title: 'Service CTA Button',
    icon: 'megaphone',
    category: 'theme',
    attributes: {
      rel: { type: 'string' },
      target: { type: 'string' },
    },
    supports: { html: false, align: [ 'wide', 'full' ] },
    edit: () => el('div', { className: 'components-placeholder' },
      el('div', { className: 'components-placeholder__label' }, __('Service CTA', 'at-your-service')),
      el('p', null, __('Uses CTA text + URL meta on front end', 'at-your-service'))
    ),
    save: () => null,
  } );
} )();
