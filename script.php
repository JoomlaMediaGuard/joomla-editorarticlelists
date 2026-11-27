<?php
/**
 * @package     Joomla.Package
 * @subpackage  pkg_editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;

// Package installer script implementing Joomla 4/5/6 InstallerScriptInterface
return new class () implements InstallerScriptInterface {
	public function install(InstallerAdapter $adapter): bool
	{
		return true;
	}

	public function update(InstallerAdapter $adapter): bool
	{
		return true;
	}

	public function uninstall(InstallerAdapter $adapter): bool
	{
		return true;
	}

	public function preflight(string $type, InstallerAdapter $adapter): bool
	{
		return true;
	}

	// Automatically enable the companion content plugin on fresh install or discover_install
	public function postflight(string $type, InstallerAdapter $adapter): bool
	{
		if ($type === 'install' || $type === 'discover_install') {
			$this->enablePlugin();
		}

		return true;
	}

	// Set enabled = 1 for plg_content_editorarticlelists in the #__extensions table
	private function enablePlugin(): void
	{
		$db    = Factory::getContainer()->get('DatabaseDriver');
		$query = $db->getQuery(true)
			->update($db->quoteName('#__extensions'))
			->set($db->quoteName('enabled') . ' = 1')
			->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
			->where($db->quoteName('folder') . ' = ' . $db->quote('content'))
			->where($db->quoteName('element') . ' = ' . $db->quote('editorarticlelists'));

		$db->setQuery($query);
		$db->execute();
	}
};
