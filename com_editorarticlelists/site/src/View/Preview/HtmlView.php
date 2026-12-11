<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace MGajdzinski\Component\Editorarticlelists\Site\View\Preview;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

// View class for the editorial article preview layout (preview)
class HtmlView extends BaseHtmlView
{
	public $item;
	public $params;

	public function display($tpl = null): void
	{
		parent::display($tpl);
	}
}
