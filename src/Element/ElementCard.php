<?php

namespace Antlion\ElementCard\Elements;

use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use DNADesign\Elemental\Models\BaseElement;
use SilverStripe\LinkField\Form\LinkField;
use SilverStripe\LinkField\Models\Link;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\HeaderField;
use SilverStripe\Forms\ToggleCompositeField;
use App\Forms\InlineColorField;

/**
 * @property string $CardAppearance
 * @property string $Theme
 * @property string $BackgroundColor
 * @property string $HorizontalAlignment
 * @property int $ImageID
 * @property int $ElementLinkID
 * @method Image Image()
 * @method Link ElementLink()
 */
class ElementCard extends BaseElement
{
    /**
     * @var string
     * @config
     */
    private static string $table_name = 'ElementCard';

    /**
     * @var string
     * @config
     */
    private static string $singular_name = 'Card';

    /**
     * @var string
     * @config
     */
    private static string $plural_name = 'Cards';

    /**
     * @var string
     * @config
     */
    private static string $description = 'A card element';

    /**
     * @var string
     * @config
     */
    private static string $icon = 'font-icon-block-user-4';

    /**
     * @var array|string[]
     * @config
     */
    private static array $db = [
        'Content'              => 'HTMLText',
        'CardAppearance'       => 'Enum("Vertical, Horizontal, Hover, Gradient", "Vertical")',
        'Theme'                => "Enum('light,dark','light')",
        'BackgroundColor'      => 'Varchar(20)',
        'HorizontalAlignment'  => "Enum('text-left,text-center,text-right','text-left')",
    ];

    /**
     * @var array|string[]
     * @config
     */
    private static array $has_one = [
        'Image' => Image::class,
        'ElementLink' => Link::class,
    ];

     /**
     * @var array|string[]
     * @config
     */
    private static array $owns = [
        'Image',
        'ElementLink',
    ];

    /**
     * @var array
     * @config
     */
    private static $cascade_duplicates = [
        'ElementLink',
    ];

    /**
     * @var array
     * @config
     */
    private static array $cascade_deletes = [
        'ElementLink',
    ];

    public function getCMSFields(): FieldList
    {
        $this->beforeUpdateCMSFields(function (FieldList $fields) {
            $fields->dataFieldByName('Content')->setTitle('Description')->setRows(8);
            $fields->dataFieldByName('Image')->setFolderName('Uploads/Elements/Card');
            $fields->replaceField(
                'ElementLinkID',
                LinkField::create('ElementLink')->setTitle('Link')
            );
        });

        $fields = parent::getCMSFields();

        $fields->removeByName(['CardAppearance', 'Theme', 'BackgroundColor', 'HorizontalAlignment']);

        $fields->addFieldToTab('Root.Main', ToggleCompositeField::create(
            'CardAppearanceGroup',
            'Appearance',
            [
                HeaderField::create('LayoutHeading', 'Layout', 4),
                DropdownField::create('CardAppearance', 'Card style', [
                    'Vertical'   => 'Vertical — image above content',
                    'Horizontal' => 'Horizontal — image beside content',
                    'Hover'      => 'Hover — overlay on image',
                    'Gradient'   => 'Gradient — image with gradient overlay',
                ]),

                HeaderField::create('StyleHeading', 'Style', 4),
                DropdownField::create('Theme', 'Colour theme', [
                    'light' => 'Light',
                    'dark'  => 'Dark',
                ]),
                InlineColorField::create('BackgroundColor', 'Background colour'),
                DropdownField::create('HorizontalAlignment', 'Text alignment', [
                    'text-left'   => 'Left',
                    'text-center' => 'Center',
                    'text-right'  => 'Right',
                ]),
            ]
        ));

        return $fields;
    }

    public function TextColor(): string
    {
        return $this->Theme === 'dark' ? '#fff' : '#111';
    }

    public function AlignmentClass(): string
    {
        return $this->HorizontalAlignment ?: 'text-left';
    }

    /**
     * @return string
     */
    public function getSummary(): string
    {
        $summary = $this->dbObject('Content')->Summary(20);
        return $summary ?: '';
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return _t(__CLASS__ . '.BlockType', 'Card');
    }
}