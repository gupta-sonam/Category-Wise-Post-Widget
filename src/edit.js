import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl, RangeControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

export default function Edit({ attributes, setAttributes }) {
    const { 
        title = '',
        selectedCategory = 0,
        postsToShow = 5,
        displayExcerpt = false
    } = attributes;

    // Get categories from WordPress
    const categories = useSelect((select) => {
        return select('core').getEntityRecords('taxonomy', 'category', { per_page: -1 });
    }, []);

    return (
        <div {...useBlockProps()}>
            <InspectorControls>
                <PanelBody title={__('Settings')}>
                    <TextControl
                        label={__('Title')}
                        value={title}
                        onChange={(value) => setAttributes({ title: value })}
                    />
                    <SelectControl
                        label={__('Category')}
                        value={selectedCategory}
                        options={[
                            { label: __('All Categories'), value: 0 },
                            ...(categories?.map((category) => ({
                                label: category.name,
                                value: category.id
                            })) || [])
                        ]}
                        onChange={(value) => setAttributes({ selectedCategory: parseInt(value) })}
                    />
                    <RangeControl
                        label={__('Number of posts')}
                        value={postsToShow}
                        onChange={(value) => setAttributes({ postsToShow: value })}
                        min={1}
                        max={20}
                    />
                    <ToggleControl
                        label={__('Show excerpt')}
                        checked={displayExcerpt}
                        onChange={(value) => setAttributes({ displayExcerpt: value })}
                    />
                </PanelBody>
            </InspectorControls>

            <div className="category-posts-block-preview">
                <h3>{title || __('Latest Posts')}</h3>
                <p>
                    {__('Displaying')} {postsToShow} {__('posts from')} {
                        selectedCategory === 0 ? 
                        __('all categories') : 
                        categories?.find(c => c.id === selectedCategory)?.name || __('selected category')
                    }
                </p>
                {displayExcerpt && <p>{__('(With excerpts)')}</p>}
            </div>
        </div>
    );
}