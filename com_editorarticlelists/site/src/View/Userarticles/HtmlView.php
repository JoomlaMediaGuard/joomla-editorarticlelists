<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace MGajdzinski\Component\Editorarticlelists\Site\View\Userarticles;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
	protected $params;

	public function display($tpl = null): void
	{
		$this->params = Factory::getApplication()->getParams();

		parent::display($tpl);
	}
}
