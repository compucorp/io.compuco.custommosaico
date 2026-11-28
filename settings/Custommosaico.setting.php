<?php
use CRM_Mosaico_ExtensionUtil as E;

return [
  'custommosaico_brand_selected_fonts' => [
    'name' => 'custommosaico_brand_selected_fonts',
    'type' => 'Array',
    'is_domain' => 1,
    'description' => E::ts('Names of custom fonts to be used in mosaico editor'),
    'default' => [],
    'title' => E::ts('Brand Fonts'),
    'is_help' => TRUE,
    'help' => ["id" => "custommosaico_brand_fonts_select", "file" => "CRM/Custommosaico/Form/Settings"],
    // CiviCRM 6.20+ settings pages show a setting's help from help_text; 'help' above is read by 6.4.
    'help_text' => [
      E::ts('Specify your organisation\'s brand fonts. They will appear as options in the font selection box on the Mosaico compose mailing screen.'),
      E::ts('You should add each brand font separately as options, only the name of the font is required in the Label and Value field i.e. Lato or Montserrat, and it is case-sensitive.'),
    ],
    'html_attributes' => [
      'class' => 'crm-select2 huge',
      'data-option-edit-path' => 'civicrm/admin/options/custommosaico_brand_fonts',
      'multiple' => 1,
    ],
    'html_type' => 'select',
    'settings_pages' => ['mosaico' => ['weight' => 150]],
    'pseudoconstant' => ['optionGroupName' => 'custommosaico_brand_fonts'],
  ],
  'custommosaico_brand_selected_colors' => [
    'name' => 'custommosaico_brand_selected_colors',
    'type' => 'Array',
    'is_domain' => 1,
    'description' => E::ts('Organisation brand colours'),
    'default' => [],
    'title' => E::ts('Brand Colours'),
    'is_help' => TRUE,
    'help' => ["id" => "custommosaico_brand_colors_select", "file" => "CRM/Custommosaico/Form/Settings"],
    // CiviCRM 6.20+ settings pages show a setting's help from help_text; 'help' above is read by 6.4.
    'help_text' => [
      E::ts('Specify your organisation\'s brand colours to make selecting these brand colours easier for users. They will appear as options in the colour picker on the Mosaico compose mailing screen.'),
      E::ts('You should add each brand colour separately as options in the following Hex format i.e. #000000 or #ffffff with no trailing characters or spaces but including the #.'),
    ],
    'html_attributes' => [
      'class' => 'crm-select2 huge',
      'data-option-edit-path' => 'civicrm/admin/options/custommosaico_brand_colors',
      'multiple' => 1,
    ],
    'html_type' => 'select',
    'settings_pages' => ['mosaico' => ['weight' => 151]],
    'pseudoconstant' => ['optionGroupName' => 'custommosaico_brand_colors'],
  ],
  'custommosaico_brand_use_selected_colors' => [
    'name' => 'custommosaico_brand_use_selected_colors',
    'type' => 'Boolean',
    'default' => FALSE,
    'html_type' => 'checkbox',
    'is_domain' => 1,
    'title' => E::ts('Use the selected brand colours in Mosaico editor.'),
    'description' => ts('If enabled, Mosaico editor will display the selected brand colours in the colour picker.'),
    'settings_pages' => ['mosaico' => ['weight' => 152]],
  ],
  'custommosaico_hide_versafix_compuco_base_template' => [
    'name' => 'custommosaico_hide_versafix_compuco_base_template',
    'type' => 'Boolean',
    'default' => TRUE,
    'html_type' => 'checkbox',
    'is_domain' => 1,
    // Core applies a setting's default only to settings that declare is_contact (SettingsManager::getDefaults
    // filters on is_contact = 0); without it this setting reads NULL when unset, and CiviCRM 6.20's toggle,
    // which ignores the 'checked' attribute below, shows it off and saves FALSE.
    'is_contact' => 0,
    'title' => E::ts('Hide Versafix Compuco base template.'),
    'description' => ts('If enabled, Mosaico editor will not display Versafix Compuco base template.'),
    'settings_pages' => ['mosaico' => ['weight' => 153]],
    'html_attributes' => [
      'checked' => TRUE,
    ],
  ],
];
