<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  Content.editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace MGajdzinski\Plugin\Content\Editorarticlelists\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Event\Content\AfterDisplayEvent;
use Joomla\CMS\Event\Content\BeforeDisplayEvent;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;

// Content plugin rendering a return button on article preview when opened from Editor Article Lists
final class Editorarticlelists extends CMSPlugin implements SubscriberInterface
{
	// Enable automatic loading of plugin language files
	protected $autoloadLanguage = true;

	// Register Joomla content display events handled by this plugin
	public static function getSubscribedEvents(): array
	{
		return [
			'onContentBeforeDisplay' => 'onContentBeforeDisplay',
			'onContentAfterDisplay'  => 'onContentAfterDisplay',
		];
	}

	// Render return button above the article if position is set to "top" or "both"
	public function onContentBeforeDisplay(BeforeDisplayEvent $event): void
	{
		// Execute only on the frontend (site) and within single article view (com_content.article)
		if (!$this->getApplication()->isClient('site') || $event->getContext() !== 'com_content.article') {
			return;
		}

		$position = $this->params->get('button_position', 'both');

		if ($position !== 'top' && $position !== 'both') {
			return;
		}

		$html = $this->buildReturnButton($event->getItem());

		if ($html !== '') {
			$event->addResult($html);
		}
	}

	// Render return button below the article if position is set to "bottom" or "both"
	public function onContentAfterDisplay(AfterDisplayEvent $event): void
	{
		// Execute only on the frontend (site) and within single article view (com_content.article)
		if (!$this->getApplication()->isClient('site') || $event->getContext() !== 'com_content.article') {
			return;
		}

		$position = $this->params->get('button_position', 'both');

		if ($position !== 'bottom' && $position !== 'both') {
			return;
		}

		$html = $this->buildReturnButton($event->getItem());

		if ($html !== '') {
			$event->addResult($html);
		}
	}

	// Build the return button HTML if the current article matches the one stored in user session
	private function buildReturnButton(object $item): string
	{
		$app = $this->getApplication();

		// Ignore and clear session state if it was created for the com_content component's own preview view
		if ($app->getUserState('com_editorarticlelists.return_is_preview', false)) {
			$app->setUserState('com_editorarticlelists.return_url', null);
			$app->setUserState('com_editorarticlelists.return_article_id', null);
			$app->setUserState('com_editorarticlelists.return_menu_title', null);
			$app->setUserState('com_editorarticlelists.return_is_preview', null);

			return '';
		}

		// Retrieve article ID and return state saved by DisplayController::preview()
		$articleId = (int) ($item->id ?? 0);
		$savedId   = (int) $app->getUserState('com_editorarticlelists.return_article_id', 0);
		$returnUrl = (string) $app->getUserState('com_editorarticlelists.return_url', '');
		$menuTitle = trim((string) $app->getUserState('com_editorarticlelists.return_menu_title', ''));

		// Security and match check: render button only for the matching article and internal return URL
		if ($articleId <= 0 || $articleId !== $savedId || $returnUrl === '' || !Uri::isInternal($returnUrl)) {
			return '';
		}

		// Explicitly load plugin language file to ensure translations are available on frontend
		$this->loadLanguage();

		$safeUrl = htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8');

		// Use originating menu item title in the button label if available, otherwise fall back to default label
		if ($menuTitle !== '') {
			$label = htmlspecialchars(Text::sprintf('PLG_CONTENT_EDITORARTICLELISTS_BACK_TOOLTIP', $menuTitle), ENT_QUOTES, 'UTF-8');
		} else {
			$label = htmlspecialchars(Text::_('PLG_CONTENT_EDITORARTICLELISTS_BACK_TOOLTIP_DEFAULT'), ENT_QUOTES, 'UTF-8');
		}

		// Return Bootstrap button HTML markup
		return '<div class="com-editorarticlelists-back my-3">'
			. '<a href="' . $safeUrl . '" class="btn btn-secondary btn-sm">'
			. '<span class="icon-arrow-left me-1" aria-hidden="true"></span>' . $label
			. '</a>'
			. '</div>';
	}
}
