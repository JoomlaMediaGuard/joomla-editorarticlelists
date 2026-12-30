<?php
/**
 * @package     EditorArticleLists
 * @subpackage  com_editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Installer\Installer;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;
use Joomla\Database\ParameterType;

return new class () implements InstallerScriptInterface {
    public function install(InstallerAdapter $parent): bool
    {
        return true;
    }

    public function update(InstallerAdapter $parent): bool
    {
        return true;
    }

    public function uninstall(InstallerAdapter $parent): bool
    {
        return true;
    }

    public function preflight(string $type, InstallerAdapter $parent): bool
    {
        return true;
    }

    public function postflight(string $type, InstallerAdapter $parent): bool
    {
        if (!in_array($type, ['install', 'update', 'discover_install'], true)) {
            return true;
        }

        $this->cleanupLegacyPackage();

        return true;
    }

    private function cleanupLegacyPackage(): void
    {
        $db = Factory::getContainer()->get('DatabaseDriver');

        // 1. Detach com_editorarticlelists from the legacy package (set package_id = 0)
        $query = $db->getQuery(true)
            ->update($db->quoteName('#__extensions'))
            ->set($db->quoteName('package_id') . ' = 0')
            ->where($db->quoteName('type') . ' = ' . $db->quote('component'))
            ->where($db->quoteName('element') . ' = ' . $db->quote('com_editorarticlelists'));
        $db->setQuery($query);
        $db->execute();

        // 2. Find and cleanly uninstall the legacy content plugin (plg_content_editorarticlelists)
        $query = $db->getQuery(true)
            ->select($db->quoteName('extension_id'))
            ->from($db->quoteName('#__extensions'))
            ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
            ->where($db->quoteName('folder') . ' = ' . $db->quote('content'))
            ->where($db->quoteName('element') . ' = ' . $db->quote('editorarticlelists'));
        $db->setQuery($query);
        $pluginId = (int) $db->loadResult();

        $cleanedLegacy = false;

        if ($pluginId > 0) {
            $installer = new Installer();
            $installer->setDatabase($db);
            $installer->uninstall('plugin', $pluginId);
            $cleanedLegacy = true;
        }

        // 3. Remove the empty legacy package shell (pkg_editorarticlelists) if present
        $query = $db->getQuery(true)
            ->select($db->quoteName('extension_id'))
            ->from($db->quoteName('#__extensions'))
            ->where($db->quoteName('type') . ' = ' . $db->quote('package'))
            ->where($db->quoteName('element') . ' = ' . $db->quote('pkg_editorarticlelists'));
        $db->setQuery($query);
        $packageId = (int) $db->loadResult();

        if ($packageId > 0) {
            // Remove update site mappings for the legacy package
            $query = $db->getQuery(true)
                ->select($db->quoteName('update_site_id'))
                ->from($db->quoteName('#__update_sites_extensions'))
                ->where($db->quoteName('extension_id') . ' = :extId')
                ->bind(':extId', $packageId, ParameterType::INTEGER);
            $db->setQuery($query);
            $siteIds = $db->loadColumn();

            $query = $db->getQuery(true)
                ->delete($db->quoteName('#__update_sites_extensions'))
                ->where($db->quoteName('extension_id') . ' = :extId')
                ->bind(':extId', $packageId, ParameterType::INTEGER);
            $db->setQuery($query);
            $db->execute();

            foreach ($siteIds as $siteId) {
                $siteId = (int) $siteId;
                $query = $db->getQuery(true)
                    ->select('COUNT(*)')
                    ->from($db->quoteName('#__update_sites_extensions'))
                    ->where($db->quoteName('update_site_id') . ' = :siteId')
                    ->bind(':siteId', $siteId, ParameterType::INTEGER);
                $db->setQuery($query);

                if ((int) $db->loadResult() === 0) {
                    $query = $db->getQuery(true)
                        ->delete($db->quoteName('#__update_sites'))
                        ->where($db->quoteName('update_site_id') . ' = :siteId')
                        ->bind(':siteId', $siteId, ParameterType::INTEGER);
                    $db->setQuery($query);
                    $db->execute();
                }
            }

            // Remove legacy package record from #__extensions
            $query = $db->getQuery(true)
                ->delete($db->quoteName('#__extensions'))
                ->where($db->quoteName('extension_id') . ' = :extId')
                ->bind(':extId', $packageId, ParameterType::INTEGER);
            $db->setQuery($query);
            $db->execute();

            // Remove legacy package manifest file if it exists
            $manifestPath = JPATH_ADMINISTRATOR . '/manifests/packages/pkg_editorarticlelists.xml';
            if (is_file($manifestPath)) {
                @unlink($manifestPath);
            }

            $cleanedLegacy = true;
        }

        if ($cleanedLegacy) {
            $lang = Factory::getApplication()->getLanguage()->getTag();
            if (str_starts_with($lang, 'pl-')) {
                $msg = 'Zakończono migrację ze starego pakietu Editor Article Lists (1.0.x): przestarzała wtyczka treści oraz wpis starego pakietu zostały automatycznie usunięte.';
            } else {
                $msg = 'Migration from legacy Editor Article Lists package (1.0.x) completed: the obsolete content plugin and legacy package entry have been automatically removed.';
            }

            Factory::getApplication()->enqueueMessage($msg, 'info');
        }
    }
};
