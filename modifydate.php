<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  Content.modifydate
 *
 * @copyright   (C) 2007 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Database\DatabaseInterface;

/**
 * Joomla! SEF Plugin updated for Joomla 6.
 *
 * @since  1.5
 */
class PlgSystemModifyDate extends CMSPlugin
{
	/**
	 * Application object.
	 *
	 * @var    \Joomla\CMS\Application\CMSApplication
	 * @since  3.5
	 */
	protected $app;

	/**
	 * Add the canonical uri to the head.
	 *
	 * @return  void
	 *
	 * @since   3.5
	 */
	public function onAfterDispatch()
	{
		$doc = $this->app->getDocument();
		$ismodified = (int) $this->params->get('modify_date', 0);
		$dateformate = Text::_('DATE_FORMAT_CALENDAR_DATETIME');

		if ($ismodified === 1) {       
			// HTMLHelper replaces JHTML in modern versions
			$calendar = HTMLHelper::calendar('', 'jform[modified_new]', 'jform_modified', $dateformate, array('size' => '22', 'class' => ' required', 'showTime' => true));
			$calendar = preg_replace("/\s+|\n+|\r/", ' ', $calendar);
			
			$input  = $this->app->input;
			$option = $input->get('option');
			$view   = $input->get('view');
			$layout = $input->get('layout');
			$id     = $input->get('id');

			if ($option == 'com_content' && $view == 'article' && $layout == 'edit' && isset($id)) {
				// Modern Container DIC Database connection
				$db = Factory::getContainer()->get(DatabaseInterface::class);
				$query = $db->getQuery(true);
				$query->select('*');
				$query->from('#__content'); 
				$query->where('id = ' . (int) $id);   
				$db->setQuery($query);
				$result = $db->loadObjectList();
				$resultmodified = '';

				if (!empty($result)) {
					$result = $result[0];
					$resultmodified = $result->modified;
				}

				if ($resultmodified) { 		
					$doc->addScriptDeclaration("
					window.onload = (event) => {
						document.getElementById('jform_modified').removeAttribute('readonly');
						var valued = '" . $resultmodified . "';
						console.log(valued);
						document.getElementById('jform_modified').parentNode.setAttribute('id','modifydated');

						document.getElementById('modifydated').parentNode.setAttribute('id','modifydatedid');
						var elem = document.getElementById('jform_modified_btn');
						if (elem) elem.parentNode.removeChild(elem);
						var elemField = document.getElementById('jform_modified');
						if (elemField) elemField.parentNode.removeChild(elemField);
						document.getElementById('modifydatedid').innerHTML = '" . $calendar . "';
						var elements = document.querySelectorAll('#modifydatedid .field-calendar'); 
						for (var i = 0; i < elements.length; i++) {            
							JoomlaCalendar.init(elements[i]); 
						} 
						document.getElementById('jform_modified').setAttribute('value', valued);
						document.getElementById('jform_modified').setAttribute('data-alt-value', valued);
					};");
				} else {
					$doc->addScriptDeclaration("
					window.onload = (event) => {
						document.getElementById('jform_modified').removeAttribute('readonly');
						var valued = document.getElementById('jform_modified').value;
						console.log(valued);
						document.getElementById('jform_modified').parentNode.setAttribute('id','modifydated');

						document.getElementById('modifydated').parentNode.setAttribute('id','modifydatedid');
						var elem = document.getElementById('jform_modified_btn');
						if (elem) elem.parentNode.removeChild(elem);
						var elemField = document.getElementById('jform_modified');
						if (elemField) elemField.parentNode.removeChild(elemField);
						document.getElementById('modifydatedid').innerHTML = '" . $calendar . "';
						var elements = document.querySelectorAll('#modifydatedid .field-calendar'); 
						for (var i = 0; i < elements.length; i++) {            
							JoomlaCalendar.init(elements[i]); 
						} 
						document.getElementById('jform_modified').setAttribute('value', valued);
						document.getElementById('jform_modified').setAttribute('data-alt-value', valued);
					};");
				}
			}
		} else {
			return;
		}
	}

	/**
	 * Convert the site URL to fit to the HTTP request.
	 *
	 * @return  void
	 */
	public function onAfterRender()
	{
	}

	/**
	 * Convert the updated the modified the date of article.
	 *
	 * @return  bool
	 */
	public function onContentAfterSave($context, $article, $isNew) 
	{
		$ismodified = (int) $this->params->get('modify_date', 0);
		$input      = $this->app->input;
		$id         = $input->get('id');

		if ($ismodified === 1 && isset($id)) {
			// Extract securely via modern Framework input filtering instead of global $_POST
			$jform = $input->post->get('jform', array(), 'array');

			if (isset($jform['modified_new'])) {
				$date_forchange = date('Y-m-d H:i:s', strtotime($jform['modified_new']));
				
				$db = Factory::getContainer()->get(DatabaseInterface::class);
				$query = $db->getQuery(true);
				
				$fields = array(
					$db->quoteName('modified') . ' = ' . $db->quote($date_forchange)
				);
				$conditions = array($db->quoteName('id') . ' = ' . (int) $id);

				$query->update($db->quoteName('#__content'))->set($fields)->where($conditions);
				$db->setQuery($query);
				$db->execute();
			}
		}
		return true;
	}

	/**
	 * Check the buffer.
	 *
	 * @param   string  $buffer  Buffer to be checked.
	 *
	 * @return  void
	 */
	private function checkBuffer($buffer)
	{
	}
}
?>



AI Mode response is ready
