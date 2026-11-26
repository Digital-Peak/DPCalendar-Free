<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2014 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Dispatcher;

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\Event\BeforeExecuteEvent;
use Joomla\CMS\Dispatcher\ComponentDispatcher;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Event\DispatcherInterface;

class Dispatcher extends ComponentDispatcher
{
	public function dispatch(): void
	{
		// Determine the version
		$path = JPATH_ADMINISTRATOR . '/components/com_dpcalendar/dpcalendar.xml';
		if (file_exists($path)) {
			$manifest = simplexml_load_file($path);
			$this->input->set('DPCALENDAR_VERSION', $manifest instanceof \SimpleXMLElement ? (string)$manifest->version : '');
		}

		// Map the front location form controller
		if ($this->input->get('task') == 'locationform.save') {
			$this->input->set('task', 'location.save');
		}

		$eId = $this->input->getInt('id');
		if ($eId && !$this->input->getInt('e_id')) {
			$this->input->set('e_id', $eId);
		}

		PluginHelper::importPlugin('dpcalendar');
		Factory::getContainer()->get(DispatcherInterface::class)->dispatch('onDPCalendarBeforeExecute', new BeforeExecuteEvent('onDPCalendarBeforeExecute', ['input' => $this->input]));

		parent::dispatch();
	}
}
