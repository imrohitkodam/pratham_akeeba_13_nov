<?php
/**
 * @package     JGive
 * @subpackage  com_jgive
 *
 * @author      Techjoomla <extensions@techjoomla.com>
 * @copyright   Copyright (C) 2009 - 2019 Techjoomla. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Session\Session;

$document = Factory::getDocument();
$core_js  = Uri::root() . 'media/system/js/core.js';
$flg      = 0;

foreach ($document->_scripts as $name => $ar)
{
	if ($name == $core_js)
	{
		$flg = 1;
	}
}

if ($flg == 0)
{
	echo "<script type='text/javascript' src='" . $core_js . "'></script>";
}

ToolbarHelper::preferences('com_jgive');
HTMLHelper::_('bootstrap.tooltip');
HTMLHelper::_('behavior.multiselect');
HTMLHelper::_('formbehavior.chosen', 'select');

$app = Factory::getApplication();

if ($app->isClient('site'))
{
	Session::checkToken('get') or die(Text::_('JINVALID_TOKEN'));
}

$function = $app->input->getCmd('function', 'jSelectCampaign_');
?>
<script type="text/javascript">
Joomla.submitbutton = function(action)
{
	var form = document.adminForm;

	if(action=='placeOrder')
	{
		Joomla.submitform(action);
	}
	else
		Joomla.submitform(action);
	}
</script>
<?php
$listOrder = $this->state->get('list.ordering');
$listDirn  = $this->state->get('list.direction');

	if ($this->issite)
	{
		?>
		<div class="well" >
			<div class="alert alert-error">
				<span ><?php echo Text::_('COM_JGIVE_NO_ACCESS_MSG'); ?> </span>
			</div>
		</div>
		<?php
		return false;
	}

	if ($this->issite)
	{
		?>
		<!--page header-->
		<div class="componentheading">
			<?php echo Text::_('COM_JGIVE_ALL_CAMPAIGNS');?>
		</div>
		<hr/>
		<?php
	}
	?>

	<form action="index.php" method="post" name="adminForm" id="adminForm">
		<?php
		if (empty($this->items))
		{
			?>
			<div class="alert alert-no-items">
				<?php echo Text::_('COM_JGIVE_NO_CAMPAIGN_FOUND');?>
			</div>
			<?php
		}
		else
		{
		?>
			<div class="btn-group pull-right hidden-phone">
				<label for="limit" class="element-invisible"><?php echo Text::_('JFIELD_PLG_SEARCH_SEARCHLIMIT_DESC'); ?></label>
				<?php echo $this->pagination->getLimitBox(); ?>
			</div>
			<table class="table table-striped">
				<thead>
					<tr>
						<th width=""><?php echo HTMLHelper::_('grid.sort', 'COM_JGIVE_CAMPAIGN_DETAILS', 'title', $listDirn, $listOrder); ?></th>
						<th width="">
							<?php echo Text::_('COM_JGIVE_START_DATE'); ?>
						</th>
						<th width="">
							<?php echo Text::_('COM_JGIVE_END_DATE'); ?>
						</th>
						<th width=""><?php echo HTMLHelper::_('grid.sort', 'COM_JGIVE_GOAL_AMOUNT', 'goal_amount', $listDirn, $listOrder); ?></th>
						<th width=""><?php echo HTMLHelper::_('grid.sort', 'COM_JGIVE_AMOUNT_RECEIVED', 'amount_received', $listDirn, $listOrder); ?></th>
						<th width=""><?php echo HTMLHelper::_('grid.sort', 'COM_JGIVE_ID', 'id', $listDirn, $listOrder); ?></th>
					</tr>
				</thead>
					<?php
					$j = 0;

					foreach ($this->items as $data)
					{
					?>
						<tr class="row<?php echo $j % 2;?>">
							<td>
								<div>
									<a
										class="pointer"
										onclick="if (window.parent) window.parent.<?php echo $this->escape($function);?>('<?php echo $data->id; ?>', '<?php echo $this->escape(addslashes($data->title)); ?>','<?php echo Uri::root() . substr(Route::_('index.php?option=com_jgive&view=campaign&layout=default&id=' . $data->id . '&Itemid=' . $this->singleCampaignItemid), strlen(Uri::base(true)) + 1);?>');">
										<?php echo $this->escape($data->title); ?>
									</a>
								</div>
								<div class="com_jgive_clear_both"></div>
							</td>
							<td><?php echo Factory::getDate($data->start_date)->Format(Text::_('COM_JGIVE_DATE_FORMAT_JOOMLA3'));	?></td>
							<td><?php echo Factory::getDate($data->end_date)->Format(Text::_('COM_JGIVE_DATE_FORMAT_JOOMLA3'));	?></td>
							<td> <?php echo $this->jgiveFrontendHelper->getFormattedPrice($data->goal_amount); ?></td>
							<td> <?php echo $this->jgiveFrontendHelper->getFormattedPrice($data->amount_received); ?></td>
							<td><?php echo $data->id;?></td>
						</tr>
					<?php
					$j++;
					}

					if (!$this->issite)
					{
					?>
						<tr>
							<?php $class_pagination = '';?>
							<td colspan="11" class="com_jgive_align_center <?php echo $class_pagination; ?> ">
								<?php echo $this->pagination->getListFooter(); ?>
							</td>
						</tr>
					<?php
					}
					?>
			</table>
		<?php
		}?>

		<input type="hidden" name="option" value="com_jgive" />
		<input type="hidden" name="view" value="campaigns" />
		<input type="hidden" name="layout" value="modal" />
		<input type="hidden" name="filter_order" value="<?php echo $this->lists['filter_order']; ?>" />
		<input type="hidden" name="filter_order_Dir" value="<?php echo $this->lists['filter_order_Dir']; ?>" />
		<input type="hidden" name="defaltevent" value="<?php echo $this->lists['filter_campaign_cat'];?>" />
		<input type="hidden" name="boxchecked" value="0" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="tmpl" value="component" />
		<input type="hidden" id="controller" name="controller" value="campaigns"/>
		<?php echo HTMLHelper::_('form.token'); ?>
	</form>
</div>

