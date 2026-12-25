<?php

/**
 * Bootstrap 5 Wrapper: English strings
 */

$lang['close']    = 'Close';
$lang['untitled'] = 'Untitled';

/* "Insert element" dialog on the editor toolbar */
$lang['tb_toolbar']      = 'Insert element (panel, callout, alert…)';
$lang['tb_title']        = 'Insert element';
$lang['tb_components']   = 'Element';
$lang['tb_content']      = 'Content';
$lang['tb_content_hint'] = 'Text selected in the editor is put here. Wiki syntax is allowed.';
$lang['tb_more']         = 'More options';
$lang['tb_preview']      = 'Code to insert';
$lang['tb_insert']       = 'Insert';
$lang['tb_reset']        = 'Reset';
$lang['tb_cancel']       = 'Cancel';
$lang['tb_default']      = 'default: %s';
$lang['tb_none']         = 'none';
$lang['tb_required']     = 'required';

$lang['tb_panel']            = 'Panel';
$lang['tb_panel_desc']       = 'Card with header, body and footer. Inside "Accordion" it is one collapsible item.';
$lang['tb_panel_sample']     = 'Panel content.';
$lang['tb_callout']          = 'Callout';
$lang['tb_callout_desc']     = 'Highlighted block with an icon and a title, e.g. a note or a tip.';
$lang['tb_callout_sample']   = 'Callout content.';
$lang['tb_alert']            = 'Alert';
$lang['tb_alert_desc']       = 'Coloured message, optionally with a close button.';
$lang['tb_alert_sample']     = 'Alert content.';
$lang['tb_label']            = 'Label';
$lang['tb_label_desc']       = 'Small inline label ("pill"), e.g. a system version.';
$lang['tb_label_sample']     = 'Label';
$lang['tb_button']           = 'Button';
$lang['tb_button_desc']      = 'Link styled as a button. The content must contain a wiki link [[…]].';
$lang['tb_button_sample']    = '[[start|Home]]';
$lang['tb_text']             = 'Inline text';
$lang['tb_text_desc']        = 'Colour, background, size or case for a part of a sentence.';
$lang['tb_text_sample']      = 'highlighted text';
$lang['tb_textblock']        = 'Text block';
$lang['tb_textblock_desc']   = 'One or more paragraphs with alignment, colour or size.';
$lang['tb_textblock_sample'] = 'A paragraph of text.';
$lang['tb_copy']             = 'Copyable text';
$lang['tb_copy_desc']        = 'Text with a clipboard icon on the right: one click copies it (e.g. a checksum, a command). No wiki formatting inside.';
$lang['tb_copy_sample']      = '89cd64e884eaa7660e34180ec2d70bfbedac864c';
$lang['tb_copyblock']        = 'Copyable block';
$lang['tb_copyblock_desc']   = 'Several lines of text (e.g. a script, a registry entry) with a copy button in the corner. Lines and indentation are kept.';
$lang['tb_copyblock_sample'] = "Get-FileHash .\\file.iso -Algorithm SHA1";
$lang['tb_tooltip']          = 'Tooltip';
$lang['tb_tooltip_desc']     = 'Explanation shown on hover or tap.';
$lang['tb_tooltip_sample']   = 'text with a tooltip';
$lang['tb_grid']             = 'Columns';
$lang['tb_grid_desc']        = 'Column grid. Column widths are set by "Column" (12 = full width).';
$lang['tb_grid_sample']      = "<col md=\"6\">\nFirst column.\n</col>\n<col md=\"6\">\nSecond column.\n</col>";
$lang['tb_col']              = 'Column';
$lang['tb_col_desc']         = 'One column inside "Columns". Width 1 to 12 per screen size.';
$lang['tb_col_sample']       = 'Column content.';
$lang['tb_nav']              = 'Menu';
$lang['tb_nav_desc']         = 'List of links shown as a menu (pills or tabs).';
$lang['tb_nav_sample']       = "  * [[start|Home]]\n  * [[wiki:syntax|Syntax]]";
$lang['tb_accordion']        = 'Accordion';
$lang['tb_accordion_desc']   = 'Panels with one open at a time. Each panel is one item.';
$lang['tb_accordion_sample'] = "<panel title=\"First item\">\nFirst item content.\n</panel>\n<panel title=\"Second item\">\nSecond item content.\n</panel>";
$lang['tb_tabs']             = 'Tabs';
$lang['tb_tabs_desc']        = 'Content on switchable tabs, e.g. 64-bit and 32-bit versions. Each tab is a "Tab" element.';
$lang['tb_tabs_sample']      = "<tab title=\"64-bit\">\nFirst tab content.\n</tab>\n<tab title=\"32-bit\">\nSecond tab content.\n</tab>";
$lang['tb_tab']              = 'Tab';
$lang['tb_tab_desc']         = 'One tab inside "Tabs". The first one is open.';
$lang['tb_tab_sample']       = 'Tab content.';
$lang['tb_steps']            = 'Steps';
$lang['tb_steps_desc']       = 'Numbered wiki list (items "  - ") shown as steps with numbers in circles, e.g. installation or repair.';
$lang['tb_steps_sample']     = "  - First step.\n  - Second step.\n  - Third step.";

$lang['tb_attr_type']           = 'Type';
$lang['tb_attr_title']          = 'Title';
$lang['tb_attr_subtitle']       = 'Subtitle';
$lang['tb_attr_footer']         = 'Footer';
$lang['tb_attr_icon']           = 'Icon';
$lang['tb_attr_no-body']        = 'Content without inner padding';
$lang['tb_attr_dismiss']        = 'Close button';
$lang['tb_attr_color']          = 'Colour';
$lang['tb_attr_size']           = 'Size';
$lang['tb_attr_block']          = 'Full width';
$lang['tb_attr_disabled']       = 'Disabled';
$lang['tb_attr_background']     = 'Background';
$lang['tb_attr_align']          = 'Alignment';
$lang['tb_attr_transform']      = 'Letter case';
$lang['tb_attr_placement']      = 'Placement';
$lang['tb_attr_html']           = 'Wiki syntax in tooltip';
$lang['tb_attr_tooltip_title']  = 'Tooltip text';
$lang['tb_attr_stacked']        = 'Vertical';
$lang['tb_attr_justified']      = 'Equal width items';
$lang['tb_attr_collapsed']      = 'All collapsed at start';
$lang['tb_attr_level']          = 'Title heading level';
$lang['tb_attr_tab_title']      = 'Tab title';
$lang['tb_attr_steps_type']     = 'Number colour';
$lang['tb_attr_xs']             = 'Width: any screen';
$lang['tb_attr_sm']             = 'Width from 576 px';
$lang['tb_attr_md']             = 'Width from 768 px';
$lang['tb_attr_lg']             = 'Width from 992 px';
$lang['tb_attr_id']             = 'Identifier (id)';
$lang['tb_attr_class']          = 'Extra CSS classes';
$lang['tb_attr_text_type']      = 'Text colour';
$lang['tb_attr_textblock_type'] = 'Text colour';

$lang['tb_hint_icon']           = 'Bootstrap Icons classes, e.g. bi bi-info-circle.';
$lang['tb_hint_callout_icon']   = 'true: icon by type. Other icon: Bootstrap Icons classes, e.g. bi bi-lightbulb. Empty: no icon.';
$lang['tb_hint_callout_color']  = 'Border colour instead of the type colour, e.g. #0A6C8C.';
$lang['tb_hint_text_size']      = 'small or a CSS size, e.g. 1.25rem, 120%.';
$lang['tb_hint_textblock_size'] = 'small or a CSS size, e.g. 1.25rem, 120%.';
$lang['tb_hint_tooltip_html']   = 'Bold, links etc. in the tooltip text.';
$lang['tb_hint_no-body']        = 'E.g. for a table or list spanning the whole panel.';
$lang['tb_hint_class']          = 'Separated by spaces.';
$lang['tb_hint_id']             = 'Letters, digits, - and _, starting with a letter.';
$lang['tb_hint_level']          = 'Default 4. Below a "== … ==" section (level 2) choose 3 to keep the heading order.';
$lang['tb_hint_tab_id']         = 'A link [[#id]] opens this tab.';

$lang['tb_values'] = [];

/* Gallery {{gallery>…}} (syntax/gallery.php) and its preview window (script.js) */
$lang['gallery_empty']       = 'No images in this gallery.';
$lang['gallery_unsupported'] = 'Options ignored (not supported by the fork): %s';
$lang['js']['lb_close']   = 'Close';
$lang['js']['lb_prev']    = 'Previous image';
$lang['js']['lb_next']    = 'Next image';
$lang['js']['lb_counter'] = 'Image %1 of %2';
$lang['js']['lb_details'] = 'Image details';

/* Copyable text <copy> and <COPY> (syntax/copy.php, script.js) */
$lang['copy']              = 'Copy to clipboard';
$lang['copied']            = 'Copied';
$lang['js']['copy_failed'] = 'Copying failed. Select the text and copy it manually.';
