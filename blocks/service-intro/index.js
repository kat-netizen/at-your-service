/* global wp */
( function() {
  const { registerBlockType } = wp.blocks;
  const el = wp.element.createElement;
  const __ = wp.i18n.__;

  registerBlockType( 'atys/service-intro', {
    title: 'Service Intro',
    icon: 'editor-paragraph',
    category: 'theme',
    supports: { html: false, align: [ 'wide', 'full' ] },
    edit: () => el('div', { className: 'components-placeholder' },
      el('div', { className: 'components-placeholder__label' }, __('Service Intro', 'at-your-service')),
      el('p', null, __('Shows excerpt or summary on front end', 'at-your-service'))
    ),
    save: () => null,
  } );
} )();
