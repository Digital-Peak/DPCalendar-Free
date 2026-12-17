<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2021 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Api\View\Tickets;

\defined('_JEXEC') or die;

use DigitalPeak\Component\DPCalendar\Administrator\Model\TicketModel;
use DigitalPeak\Component\DPCalendar\Api\Serializer\DPCalendar;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\CMS\Router\Exception\RouteNotFoundException;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;
use Joomla\Database\DatabaseInterface;

class JsonapiView extends BaseApiView
{
	protected $fieldsToRenderItem = [
		'id',
		'uid',
		'booking_id',
		'event_id',
		'user_id',
		'email',
		'first_name',
		'name',
		'telephone',
		'country',
		'province',
		'city',
		'zip',
		'street',
		'number',
		'latitude',
		'longitude',
		'created',
		'state',
		'public',
		'price',
		'type',
		'certificate_send_date'
	];

	protected $fieldsToRenderList = [
		'id',
		'uid',
		'booking_id',
		'event_id',
		'user_id',
		'email',
		'first_name',
		'name',
		'telephone',
		'country',
		'province',
		'city',
		'zip',
		'street',
		'number',
		'latitude',
		'longitude',
		'created',
		'state',
		'public',
		'price',
		'type',
		'certificate_send_date'
	];

	protected $relationship = [
		'user',
		'event',
		'booking',
	];

	public function __construct($config = [])
	{
		if (\array_key_exists('contentType', $config)) {
			$this->serializer = new DPCalendar($config['contentType']);
		}

		parent::__construct($config);
	}

	public function displayList(?array $items = null)
	{
		foreach (FieldsHelper::getFields('com_dpcalendar.ticket') as $field) {
			$this->fieldsToRenderList[] = $field->id;
		}

		return parent::displayList($items);
	}

	public function displayItem($item = null)
	{
		foreach (FieldsHelper::getFields('com_dpcalendar.ticket') as $field) {
			$this->fieldsToRenderItem[] = $field->name;
		}

		if ($item === null) {
			/** @var TicketModel $model */
			$model = $this->getModel();
			$item  = $model->getItem();
			if (!$item instanceof \stdClass || !$this->canView($item)) {
				throw new RouteNotFoundException('Item does not exist');
			}

			$item = $this->prepareItem($item);
		}

		return parent::displayItem($item);
	}

	/**
	 * Checks if the current user is allowed to see the given ticket, the same restrictions as on the list apply.
	 */
	private function canView(\stdClass $item): bool
	{
		$user = Factory::getApplication()->getIdentity();
		if (!$user || $user->guest) {
			return false;
		}

		if ($user->authorise('dpcalendar.admin.book', 'com_dpcalendar' . (empty($item->event_calid) ? '' : '.category.' . $item->event_calid))) {
			return true;
		}

		// The ticket holder and the author of the event
		if ($item->user_id == $user->id || (!empty($item->event_author) && $item->event_author == $user->id)) {
			return true;
		}

		// The host of the event
		$db    = Factory::getContainer()->get(DatabaseInterface::class);
		$query = $db->createQuery()
			->select('count(*)')
			->from('#__dpcalendar_events_hosts')
			->where('event_id = ' . (int)$item->event_id)
			->where('user_id = ' . (int)$user->id);

		return (int)$db->setQuery($query)->loadResult() > 0;
	}

	/**
	 * @param \stdClass|false $item
	 */
	protected function prepareItem($item)
	{
		if ($item === false) {
			return parent::prepareItem(new \stdClass());
		}

		foreach (FieldsHelper::getFields('com_dpcalendar.ticket', $item, true) as $field) {
			$item->{$field->name} = $field->apivalue ?? $field->rawvalue;
		}

		return parent::prepareItem($item);
	}
}
