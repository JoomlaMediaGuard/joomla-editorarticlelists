<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace MGajdzinski\Component\Editorarticlelists\Site\Service;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Component\Router\RouterBase;
use Joomla\CMS\Menu\AbstractMenu;

// Custom SEF Router generating clean /menu-alias/id-alias URLs for article preview
class Router extends RouterBase
{
	public function __construct(SiteApplication $app, AbstractMenu $menu)
	{
		parent::__construct($app, $menu);
	}

	// Build clean SEF segments: convert view=preview&id=711:proba-202 into /711-proba-202 under the active list menu item
	public function build(&$query): array
	{
		$segments = [];

		if (isset($query['view'])) {
			if ($query['view'] === 'preview' && !empty($query['id'])) {
				$segments[] = str_replace(':', '-', (string) $query['id']);
				unset($query['view'], $query['id']);
			} elseif ($query['view'] === 'userarticles' || $query['view'] === 'unpublished') {
				unset($query['view']);
			}
		}

		return $segments;
	}

	// Parse incoming SEF segment /711-proba-202 back into view=preview&id=711
	public function parse(&$segments): array
	{
		$vars = [];

		if (!empty($segments)) {
			$segment = array_shift($segments);

			if (preg_match('/^(\d+)(?:-.+)?$/', $segment, $matches)) {
				$vars['view'] = 'preview';
				$vars['id']   = (int) $matches[1];
			}
		}

		return $vars;
	}
}
