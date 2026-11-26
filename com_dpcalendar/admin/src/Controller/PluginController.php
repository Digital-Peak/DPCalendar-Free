<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2014 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Controller;

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\Event\DoActionEvent;
use DigitalPeak\Component\DPCalendar\Administrator\Plugin\DPCalendarPlugin;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Event\SubscriberInterface;

class PluginController extends BaseController
{
	public function action(): void
	{
		$plugin = $this->input->getWord('dpplugin', $this->input->getWord('plugin', ''));
		$type   = $this->input->getWord('type', 'dpcalendar');

		PluginHelper::importPlugin($type);

		if (!PluginHelper::isEnabled($type, $plugin)) {
			$pluginData = $this->getModel()->getPluginData($plugin);

			$pluginInstance = $this->app->bootPlugin($plugin, $type);
			if ($pluginInstance instanceof DPCalendarPlugin) {
				$pluginInstance->setConfig((array)$pluginData);
			}

			$pluginInstance->setDispatcher($this->getDispatcher());

			if ($pluginInstance instanceof SubscriberInterface) {
				$this->getDispatcher()->addSubscriber($pluginInstance);
			}
		}

		$this->getDispatcher()->dispatch('onDPCalendarDoAction', new DoActionEvent('onDPCalendarDoAction', ['action' => $this->input->getWord('action', ''), 'plugin' => $plugin]));
		$this->app->close();
	}
}
