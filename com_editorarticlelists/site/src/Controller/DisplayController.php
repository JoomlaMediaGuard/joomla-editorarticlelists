<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace MGajdzinski\Component\Editorarticlelists\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Uri\Uri;

/**
 * Editor Article Lists Component Display Controller
 */
class DisplayController extends BaseController
{
	/**
	 * Records the originating list URL in session and redirects to the article preview.
	 *
	 * @return  void
	 */
	public function preview(): void
	{
		$articleId    = $this->input->getInt('id', 0);
		$returnRaw    = rawurldecode($this->input->getString('return', ''));
		$targetRaw    = rawurldecode($this->input->getString('target', ''));
		$menuTitleRaw = rawurldecode($this->input->getString('menu_title', ''));

		$returnUrl = $returnRaw !== '' ? (string) base64_decode($returnRaw, true) : '';
		$targetUrl = $targetRaw !== '' ? (string) base64_decode($targetRaw, true) : '';
		$menuTitle = $menuTitleRaw !== '' ? trim((string) base64_decode($menuTitleRaw, true)) : '';

		// Security validation: accept only internal site URLs
		if ($articleId > 0 && $returnUrl !== '' && Uri::isInternal($returnUrl)) {
			$this->app->setUserState('com_editorarticlelists.return_url', $returnUrl);
			$this->app->setUserState('com_editorarticlelists.return_article_id', $articleId);
			$this->app->setUserState('com_editorarticlelists.return_menu_title', $menuTitle);
			$this->app->setUserState('com_editorarticlelists.return_is_preview', true);
		}

		if ($targetUrl !== '' && (str_starts_with($targetUrl, '/') || Uri::isInternal($targetUrl))) {
			$this->setRedirect($targetUrl);
		} else {
			$this->setRedirect(Uri::root());
		}
	}
}
