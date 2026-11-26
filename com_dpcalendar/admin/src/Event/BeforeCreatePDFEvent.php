<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use Dompdf\Dompdf;

/**
 * Fired before a PDF gets rendered.
 *
 * Event name: onDPCalendarBeforeCreatePDF
 */
class BeforeCreatePDFEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['pdf', 'item'];

	protected function onSetPdf(Dompdf $value): Dompdf
	{
		return $value;
	}

	protected function onSetItem(?\stdClass $value): ?\stdClass
	{
		return $value;
	}

	/**
	 * The PDF.
	 */
	public function getPdf(): Dompdf
	{
		return $this->arguments['pdf'];
	}

	/**
	 * The item the PDF belongs to.
	 */
	public function getItem(): ?\stdClass
	{
		return $this->arguments['item'];
	}
}
