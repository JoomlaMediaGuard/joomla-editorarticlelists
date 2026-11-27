<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Component\Router\RouterFactoryInterface;
use Joomla\CMS\Component\Router\RouterServiceInterface;
use Joomla\CMS\Component\Router\RouterServiceTrait;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\Extension\Service\Provider\RouterFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class () implements ServiceProviderInterface {
	public function register(Container $container): void
	{
		$container->registerServiceProvider(new MVCFactory('\\MGajdzinski\\Component\\Editorarticlelists'));
		$container->registerServiceProvider(new ComponentDispatcherFactory('\\MGajdzinski\\Component\\Editorarticlelists'));
		$container->registerServiceProvider(new RouterFactory('\\MGajdzinski\\Component\\Editorarticlelists'));

		$container->set(
			ComponentInterface::class,
			function (Container $container) {
				$component = new class ($container->get(ComponentDispatcherFactoryInterface::class)) extends MVCComponent implements RouterServiceInterface {
					use RouterServiceTrait;
				};
				$component->setMVCFactory($container->get(MVCFactoryInterface::class));
				$component->setRouterFactory($container->get(RouterFactoryInterface::class));

				return $component;
			}
		);
	}
};
