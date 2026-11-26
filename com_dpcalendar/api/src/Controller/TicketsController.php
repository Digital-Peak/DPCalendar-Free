<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2021 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Api\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Filter\InputFilter;
use Joomla\CMS\MVC\Controller\ApiController;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

class TicketsController extends ApiController
{
	protected $contentType = 'tickets';

	public function add(): never
	{
		// Tickets are created through a booking, otherwise the booking and event data would get inconsistent
		throw new NotAllowed('Tickets can only be created through a booking', 403);
	}

	public function delete($id = null): never
	{
		// Tickets are deleted through their booking, otherwise the booking and event data would get inconsistent
		throw new NotAllowed('Tickets can only be deleted through their booking', 403);
	}

	protected function save($recordKey = null)
	{
		$data = (array)json_decode($this->input->json->getRaw(), true, 512);

		foreach (FieldsHelper::getFields('com_dpcalendar.ticket') as $field) {
			if (!isset($data[$field->name])) {
				continue;
			}

			$data['com_fields'] ??= [];

			$data['com_fields'][$field->name] = $data[$field->name];

			unset($data[$field->name]);
		}

		$this->input->set('data', $data);

		return parent::save($recordKey);
	}

	protected function preprocessSaveData(array $data): array
	{
		// The event and booking can't be changed, the fields are disabled in the form and would fail the validation
		unset($data['event_id'], $data['booking_id']);

		return parent::preprocessSaveData($data);
	}

	public function displayList()
	{
		$apiFilterInfo = $this->input->get('filter', [], 'array');
		$filter        = InputFilter::getInstance();

		if (\array_key_exists('search', $apiFilterInfo)) {
			$this->modelState->set('filter.search', $filter->clean($apiFilterInfo['search'], 'RAW'));
		}

		if (\array_key_exists('booking_id', $apiFilterInfo)) {
			$this->modelState->set('filter.booking_id', $filter->clean($apiFilterInfo['booking_id'], 'INT'));
		}

		if (\array_key_exists('event_ids', $apiFilterInfo)) {
			$this->modelState->set('filter.event_id', explode(',', (string)$apiFilterInfo['event_ids']));
		}

		$this->modelState->set('filter.state', \array_key_exists('state', $apiFilterInfo) ? explode(',', (string)$apiFilterInfo['state']) : [1]);

		return parent::displayList();
	}
}
