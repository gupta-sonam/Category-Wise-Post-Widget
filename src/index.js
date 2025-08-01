/**
 * Registers a new block provided a unique name and an object defining its behavior.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-registration/
 */

import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import { 
    PanelBody, 
    SelectControl, 
    RangeControl, 
    ToggleControl,
    TextControl,
    RadioControl
} from '@wordpress/components';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';

registerBlockType('cwpw/category-posts', {
    title: __('Category wise post widget', 'category-wise-post-widget'),
    icon: 'admin-post',
    category: 'widgets',
    attributes: {
        title: {
            type: 'string',
            default: ''
        },
        number: {
            type: 'number',
            default: 5
        },
        category: {
            type: 'number',
            default: 0
        },
        show_excerpt: {
            type: 'boolean',
            default: false
        },
        show_image: {
            type: 'boolean',
            default: false
        },
        layout: {
            type: 'string',
            default: 'list',
            enum: ['list', 'grid']
        }
    },

    edit: ({ attributes, setAttributes }) => {
        const {
            title = '',
            number = 5,
            category = 0,
            show_excerpt = false,
            show_image = false,
            layout = 'list'
        } = attributes;

        const { categories, isLoading, error } = useSelect((select) => {
            try {
                const data = select('core').getEntityRecords('taxonomy', 'category', { per_page: -1 });
                return {
                    categories: data,
                    isLoading: !data,
                    error: null
                };
            } catch (e) {
                return {
                    categories: null,
                    isLoading: false,
                    error: e.message
                };
            }
        }, []);

       const categoryOptions = [
            { label: __('All Categories', 'category-wise-post-widget'), value: 0 }
        ];

        if (categories) {
            for (const cat of categories) {
                categoryOptions.push({ label: cat.name, value: cat.id });
            }
        }

        return (
            
            <div {...useBlockProps()}>
                <InspectorControls>
                    <PanelBody title={__('Settings', 'category-wise-post-widget')}>
                        <TextControl
                            label={__('Title', 'category-wise-post-widget')}
                            value={title}
                            onChange={(title) => setAttributes({ title })}
                        />
                        
                        <SelectControl
                            label={__('Category', 'category-wise-post-widget')}
                            value={category}
                            options={categoryOptions}
                            onChange={(category) => setAttributes({ category: parseInt(category) })}
                        />
                        
                        <RangeControl
                            label={__('Number of posts', 'category-wise-post-widget')}
                            value={number}
                            onChange={(number) => setAttributes({ number })}
                            min={1}
                            max={20}
                        />
                        
                        <ToggleControl
                            label={__('Show featured image', 'category-wise-post-widget')}
                            checked={show_image}
                            onChange={(show_image) => setAttributes({ show_image })}
                        />
                        
                        <ToggleControl
                            label={__('Show excerpt', 'category-wise-post-widget')}
                            checked={show_excerpt}
                            onChange={(show_excerpt) => setAttributes({ show_excerpt })}
                        />
                        
                        <RadioControl
                            label={__('Layout', 'category-wise-post-widget')}
                            selected={layout}
                            options={[
                                { label: __('List', 'category-wise-post-widget'), value: 'list' },
                                { label: __('Grid', 'category-wise-post-widget'), value: 'grid' }
                            ]}
                            onChange={(layout) => setAttributes({ layout })}
                        />
                    </PanelBody>
                </InspectorControls>
                
                 <div className="cwpw-block-preview">
                    <h3>{title || __('Latest Posts from Category', 'category-wise-post-widget')}</h3>
                    <div className="cwpw-preview-meta">
                        <span>{number} {__('posts', 'category-wise-post-widget')}</span>
                        <span>{__('from', 'category-wise-post-widget')} {category}</span>
                        <span>{layout} {__('layout', 'category-wise-post-widget')}</span>
                        {show_image && <span>{__('with images', 'category-wise-post-widget')}</span>}
                        {show_excerpt && <span>{__('with excerpts', 'category-wise-post-widget')}</span>}
                    </div>
                    
                    {/* Mock post items for better visualization */}
                    <div className={`cwpw-preview-posts cwpw-layout-${layout}`}>
                        {[...Array(Math.min(number, 3))].map((_, i) => (
                            <div key={i} className="cwpw-preview-post">
                                {show_image && (
                                    <div className="cwpw-preview-thumbnail"></div>
                                )}
                                <div className="cwpw-preview-content">
                                    <h4>{__('Post Title Example', 'category-wise-post-widget')}</h4>
                                    {show_excerpt && (
                                        <p>{__('This is a short example of what the post excerpt might look like...', 'category-wise-post-widget')}</p>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        );
    },

    save: () => null
});