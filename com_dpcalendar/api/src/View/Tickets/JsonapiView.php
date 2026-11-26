<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2021 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Api\View\Tickets;

\defined('_JEXEC') or die;

use DigitalPeak\Component\DPCalendar\Api\Serializer\DPCalendar;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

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

		return parent::displayItem($item);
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
