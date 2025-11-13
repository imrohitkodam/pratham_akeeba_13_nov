<?php
/**
 * @package     JGive
 * @subpackage  com_jgive
 *
 * @author      Techjoomla <extensions@techjoomla.com>
 * @copyright   Copyright (C) 2009 - 2020 Techjoomla. All rights reserved.
 * @license     http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

// No direct access
defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\FileLayout;

HTMLHelper::_('bootstrap.renderModal', 'a.modal');

// Creating Object of FrontendHelper class
$jgiveFrontendHelper = new jgiveFrontendHelper;
$campaignHelper = new campaignHelper;

// Load Chart Javascript Files.
HTMLHelper::script('media/com_jgive/vendors/js/Chart.min.js');

echo '<div id="fb-root"></div>';
	$fblike_tweet = HTMLHelper::script('media/com_jgive/javascript/fblike.js');
echo "<script type='text/javascript' src='" . $fblike_tweet . "'></script>";

$browserbar_title = htmlspecialchars($this->cdata['campaign']->title, ENT_COMPAT, 'UTF-8');
$document         = Factory::getDocument();
$document->setTitle($browserbar_title);

// Jomsocial toolbar
if (isset($this->jomsocialToolbarHtml))
{
	echo $this->jomsocialToolbarHtml;
}
?>
<div id="jgiveWrapper" class="<?php echo COM_JGIVE_WRAPPAER_CLASS;?> container">
	<div class="row af-py-15 campaignMain">
		<div class="col-12 campaignBack">
			<div class="custom-head1">
				<h6>
					<?php
					if ($this->cdata['campaign']->creator_id == $this->cdata['otherData']->loggedUserId && $this->cdata['otherData']->canEdit)
					{
						$dashboardUrl = Route::_('index.php?option=com_jgive&view=dashboard&Itemid=' . $this->cdata['otherData']->dashboardCampItemid);
					?><i class="fa fa-angle-left af-pr-5 af-font-bold" aria-hidden="true"></i>
						<a href="<?php //echo $dashboardUrl;?>" class="text-dark dd">
							
							<span><?php //echo Text::_('COM_JGIVE_SINGLE_BACKE_TO_DASHBOARD');?>Back</span>
						</a>
					<?php
					}
					else
					{
						$allCampUrl = Uri::root() . substr(
						Route::_('index.php?option=com_jgive&view=campaigns&layout=all&Itemid=' . $this->cdata['otherData']->allCampItemid),
						strlen(Uri::base(true)) + 1
						);
					?><i class="fa fa-angle-left af-pr-5 af-font-bold" aria-hidden="true"></i>
						<a href="<?php //echo $allCampUrl;?>" class="text-dark hh">
							
							<span><?php echo "Back";?></span>
						</a>
					<?php
					}?>
				</h6>
			</div>
			<div class="mt-3">
				<h2 class="af-mt-0 af-font-bold fs-title">
					<?php echo htmlspecialchars($this->cdata['campaign']->title, ENT_COMPAT, 'UTF-8'); ?>
				</h2>

			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-8 col-sm-7 col-12">
			<?php

			if ($this->cdata['campaign']->creator_id == $this->cdata['otherData']->loggedUserId && $this->cdata['otherData']->canEdit)
			{
			?>
			<div class="row af-mb-15">
				<div class="col-xs-6 af-mt-10">
					<?php

						$goal_amount = $jgiveFrontendHelper->getFormattedPrice($this->cdata['campaign']->goal_amount);
						echo Text::_('COM_JGIVE_GOAL_AMOUNT') . ':'?><?php echo $goal_amount;
					?>
				</div>
				<div class="col-xs-6">
					<select id='campaigns_graph_period' class="pull-right af-br-0">
						<option value = '0'><?php echo Text::_('COM_JGIVE_FILTER_LATEST');?></option>
						<option value = '1'><?php echo Text::_('COM_JGIVE_FILTER_LAST_MONTH');?></option>
						<option value = '2'><?php echo Text::_('COM_JGIVE_FILTER_LAST_YEAR');?></option>
					</select>
				</div>
			</div>
			<canvas id="mycampaign_graph"></canvas>
			<?php
			}
			else
			{
			?>
			<div class="campaignImg">
				<?php
				if ($this->cdata['campaign']->video_on_details_page == 1 && !empty ($this->cdata['campaign']->videoPlgParams))
				{
					$videoPlgParams = $this->cdata['campaign']->videoPlgParams;

					if (array_key_exists('type', $videoPlgParams) && ($videoPlgParams['type'] == 'youtube' || $videoPlgParams['type'] == 'vimeo'))
					{
						?>
						<iframe width="100%" height="320" src="<?php echo $videoPlgParams['file'];?>"></iframe>
					<?php
					}
					elseif ($videoPlgParams['plugin'] == 'image')
					{
						$defaultImageUrl = $videoPlgParams[$this->cdata['params']['front_campaign_detail_view']];

						echo "<img class='img-responsive' style='' src='" . $defaultImageUrl . "'/>";
					}
					else
					{
					?>
						<video width="100%" height="320" controls>
							<source src="<?php echo $videoPlgParams['file'];?>" type="<?php echo "video/" . $videoPlgParams['type'];?>">
						</video>
						<?php
					}
				}
				else
				{
					$campImg = Uri::root() . 'media/com_jgive/images/default_campaign.png';

					if (!empty($this->cdata['campaign']->image))
					{
						$campImg = $this->cdata['campaign']->image['media_l'];
					}

					if (!empty($this->cdata['campaign']->image))
					{
						if ($this->cdata['params']['front_campaign_detail_view'] == 'media')
						{
							$campImg = $this->cdata['campaign']->image['media'];
						}
						elseif($this->cdata['params']['front_campaign_detail_view'] == 'media_s')
						{
							$campImg = $this->cdata['campaign']->image['media_s'];
						}
						elseif($this->cdata['params']['front_campaign_detail_view'] == 'media_l')
						{
							$campImg = $this->cdata['campaign']->image['media_l'];
						}
						else
						{
							$campImg = $this->cdata['campaign']->image['media_l'];
						}
					}

					echo "<img class='img-responsive w-100' style='' src='" . $campImg . "'/>";
				}
				?>
			</div>
			<?php
			}
			?>
			<div class="campaing-info">
				<?php
					if ($this->cdata['campaign']->creator_id == $this->cdata['otherData']->loggedUserId && $this->cdata['otherData']->canEdit)
					{
				?>
					<p class="text-uppercase af-font-bold af-mt-10">
						<?php
						$type = ($this->cdata['campaign']->type == 'donation') ? strtoupper(Text::_('COM_JGIVE_CAMPAIGN_TYPE_DONATION')) : strtoupper(Text::_('COM_JGIVE_CAMPAIGN_TYPE_INVESTMENT'));
						echo '<b>' . strtoupper(Text::_("COM_JGIVE_CAMP_TYPE")) . ": " . $type . '</b>' . " | ";

						if ($this->cdata['campaign']->donateBtnShowStatus == 0)
						{
							echo Text::_("COM_JGIVE_DONATIONS_CLOSED");
						}
						elseif ($this->cdata['campaign']->donateBtnShowStatus == -1)
						{
							echo Text::_("COM_JGIVE_WILL_START_SOON");
						}
						elseif ($this->cdata['campaign']->donateBtnShowStatus == 1)
						{
							echo htmlspecialchars($this->cdata['campaign']->goneDays, ENT_COMPAT, 'UTF-8') . " " . Text::_("COM_JGIVE_SINGLE_DAYS_TO_GO");
						}
						?>
					</p>
					<?php
						}
						else
						{
					?>
					<p class="text-uppercase af-font-bold af-mt-10">
						<?php
							if ($this->cdata['campaign']->org_ind_type == 'non_profit')
							{
								$org_ind_type = Text::_('COM_JGIVE_ORG_NON_PROFIT');
							}
							elseif ($this->cdata['campaign']->org_ind_type == 'self_help')
							{
								$org_ind_type = Text::_('COM_JGIVE_SELF_HELP');
							}
							else
							{
								$org_ind_type = Text::_('COM_JGIVE_SELF_INDIVIDUALS');
							}

							$type = ($this->cdata['campaign']->type == 'donation') ? strtoupper(Text::_('COM_JGIVE_CAMPAIGN_TYPE_DONATION')) : strtoupper(Text::_('COM_JGIVE_CAMPAIGN_TYPE_INVESTMENT'));
						?>
						<?php //echo $type . ' ';?>
						<?php //echo ' ' . strtoupper(htmlspecialchars($this->cdata['campaign']->catname, ENT_COMPAT, 'UTF-8')) . '</b>' . ' '; ?> 
						<?php //echo ' ' . '<b>' . strtoupper(htmlspecialchars($org_ind_type, ENT_COMPAT, 'UTF-8')) . '</b>' . ' '; ?>
					</p>
					<?php
						}
					?>
				<!--Short and Long description display here-->
				<p class="text-justify text-muted mb-0">
					<!-- <?php
						$long_desc_char = $this->cdata['params']['pin_short_desc_char'] ? $this->cdata['params']['pin_short_desc_char'] : 500;

						//echo $this->cdata['campaign']->short_description . "</br>";

						if (strlen($this->cdata['campaign']->long_description) > $long_desc_char)
						{
							echo substr(strip_tags($this->cdata['campaign']->long_description, '<a>'), 0, $long_desc_char);?>
							<a href="#myModal" data-bs-toggle="modal" data-bs-target="#myModal">
								<?php echo Text::_('COM_JGIVE_CAMPAIGN_READ_MORE');?>
							</a>
						<?php
						}
						else
						{
							echo $this->cdata['campaign']->long_description;
						}
					?> -->
					<?php echo $this->cdata['campaign']->long_description; ?>
				</p>
			</div>
			<div class="ticketBookBtn d-sm-block d-none">
					<?php
						$btn_block = '';
						$class = '';
						$close_btn_style = '';

						if ($this->cdata['campaign']->donateBtnShowStatus == 0)
						{
						?>
						<div class="col-12 col-md-4 af-mb-10">
							<input type="button"
							class="btn btn-basic btn-donate btn-donate-90 af-br-0 btn-md disabled af-font-bold text-uppercase <?php echo $btn_block; ?>"
							style="<?php echo $close_btn_style; ?>"
							value="<?php echo (($this->cdata['campaign']->type == 'donation') ? Text::_('COM_JGIVE_DONATIONS_CLOSED') : Text::_('COM_JGIVE_INVESTMENTS_CLOSED'));?>"
							/>
						</div>
						<?php
						}
						elseif ($this->cdata['campaign']->donateBtnShowStatus == -1)
						{
					?>
					<div class="col-12 col-md-6 af-mb-10">
						<input type="button"
						class="btn btn-basic btn-md btn-donate btn-donate-90 af-br-0 disabled af-font-bold text-uppercase <?php echo $btn_block; ?>"
						style="<?php echo $close_btn_style; ?>"
						value="<?php echo Text::_("COM_JGIVE_WILL_START_SOON"); ?>"/>
					</div>
					<?php
						}
						elseif($this->cdata['campaign']->donateBtnShowStatus == 1)
						{
					?>
					<div class="col-12">
						<!--Working Campaign -->
						<form action="" method="post" name="donationform" id="donationform" class="text-center">
							<input type="hidden" name="cid" id="cid" value="<?php echo $this->cdata['campaign']->id;?>">

							<button type="submit" class="btn btn-primary af-font-bold btn-block btn-donate w-75 py-3" id="donate-now"
								title="<?php echo ($this->cdata['campaign']->type == 'donation') ? Text::_('COM_JGIVE_BUTTON_DONATE_TOOLTIP') : Text::_('COM_JGIVE_BUTTON_INVEST_TOOPTIP');?>">
								<?php echo strtoupper(($this->cdata['campaign']->type == 'donation') ? Text::_('COM_JGIVE_BUTTON_DONATE') : Text::_('COM_JGIVE_BUTTON_INVEST'));?>
							</button>
							<input type="hidden" name="option" value="com_jgive">
							<input type="hidden" name="task" value="donations.donate">
							<?php echo HTMLHelper::_('form.token'); ?>
						</form>
					</div>
					<?php
						}

						if ($this->enableReports
							&& $this->cdata['campaign']->creator_id == $this->cdata['otherData']->loggedUserId
							&& $this->cdata['otherData']->canEdit)
						{
					?>
					<div class="col-12 col-sm-7 col-md-6 af-mt-10">
						<form action="" method="post" name="reportform" id="reportform">
							<button type="submit" class="btn btn-primary af-font-bold btn-block"
							title="<?php echo Text::_('COM_JGIVE_BUTTON_CREATE_REPORT_TITLE'); ?>" >
								<?php echo strtoupper(Text::_('COM_JGIVE_BUTTON_CREATE_REPORT')); ?>
							</button>
							<input type="hidden" name="cid" id="cid" value="<?php echo $this->cdata['campaign']->id;?>">
							<input type="hidden" name="option" value="com_jgive">
							<input type="hidden" name="task" value="reportform.add">
							<?php echo HTMLHelper::_('form.token'); ?>
						</form>
					</div>
					<?php
						}
					?>
				</div>
			<div class="additional-info">
			<div class="row campaignTab1">
					<div class="col-12">
						<nav>
							<!--<div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
								<?php if ($this->cdata['params']['campaign_activity'] == 1 || !isset($this->cdata['params']['campaign_activity'])): ?>
									<button class="nav-link active" id="nav-camp-activity-tab" data-bs-toggle="tab" data-bs-target="#camp_activity" type="button" role="tab" aria-controls="camp_activity" aria-selected="true">
										<?php echo strtoupper(Text::_('COM_JGIVE_VENDOR_CAMPAIGNS_ACTIVITY')); ?>
									</button>
								<?php endif; ?>

								<?php if (!empty($this->cdata['donors'])): ?>
									<button class="nav-link <?php echo $this->cdata['params']['campaign_activity'] == 0 ? 'active' : ''; ?>" id="nav-camp-donors-tab" data-bs-toggle="tab" data-bs-target="#camp_donors" type="button" role="tab" aria-controls="camp_donors" aria-selected="false">
										<?php echo ($this->cdata['campaign']->type == 'donation') ? strtoupper(Text::_('COM_JGIVE_DONORS')) : strtoupper(Text::_('COM_JGIVE_INVESTORS')); ?>
										<span class="badge"><?php echo $this->cdata['campaign']->campaignDonorsCount; ?></span>
									</button>
								<?php endif; ?>

								<?php if ($this->enableReports && !empty($this->reports)): ?>
									<button class="nav-link" id="nav-camp-reports-tab" data-bs-toggle="tab" data-bs-target="#camp_reports" type="button" role="tab" aria-controls="camp_reports" aria-selected="false">
										<?php echo strtoupper(Text::_('COM_JGIVE_REPORTS')); ?>
										<span class="badge"><?php echo $this->total_reports; ?></span>
									</button>
								<?php endif; ?>

								<?php if (isset($this->item['campaign']->gallery)): ?>
									<?php if (!empty($this->cdata['image']) && $this->params->get('img_gallery')): ?>
										<button class="nav-link" id="nav-camp-gallery-tab" data-bs-toggle="tab" data-bs-target="#camp_gallery" type="button" role="tab" aria-controls="camp_gallery" aria-selected="false">
											<?php echo strtoupper(Text::_('COM_JGIVE_SINGLE_GALLERY')); ?>
										</button>
									<?php elseif (!empty($this->cdata['video']) && $this->params->get('video_gallery')): ?>
										<button class="nav-link" id="nav-camp-gallery-tab" data-bs-toggle="tab" data-bs-target="#camp_gallery" type="button" role="tab" aria-controls="camp_gallery" aria-selected="false">
											<?php echo strtoupper(Text::_('COM_JGIVE_SINGLE_GALLERY')); ?>
										</button>
									<?php endif; ?>
								<?php endif; ?>

								<?php if (count($this->extraData)): ?>
									<button class="nav-link" id="nav-additional-info-tab" data-bs-toggle="tab" data-bs-target="#additional_info" type="button" role="tab" aria-controls="additional_info" aria-selected="false">
										<?php echo strtoupper(Text::_('COM_JGIVE_EXTA_FIELDS')); ?>
									</button>
								<?php endif; ?>
							</div>-->
						</nav>
					</div>
				</div>
				<div class="row">
					<div class="col-12 af-mt-20">
						<!--<div class="tab-content p-3 border" id="nav-tabContent">
							<?php if ($this->cdata['params']['campaign_activity'] == 1 || !isset($this->cdata['params']['campaign_activity'])): ?>
								<div class="tab-pane fade active show" id="camp_activity" role="tabpanel" aria-labelledby="nav-camp-activity-tab">
									<?php echo $this->loadTemplate("activity"); ?>
								</div>
							<?php endif; ?>

							<div class="tab-pane fade <?php echo $this->cdata['params']['campaign_activity'] == 0 ? 'active show' : ''; ?>" id="camp_donors" role="tabpanel" aria-labelledby="nav-camp-donors-tab">
								<?php
								if ($this->cdata['otherData']->loggedUserId == $this->cdata['campaign']->creator_id || $this->cdata['campaign']->allow_view_donations) {
									echo $this->loadTemplate("donors");
								} else {
									echo ($this->cdata['campaign']->type == 'donation') ? Text::_('COM_JGIVE_DONATIONS_ACCESS_LOCKED') : Text::_('COM_JGIVE_INVESTMENTS_ACCESS_LOCKED');
								}
								?>
							</div>

							<div class="tab-pane fade" id="camp_reports" role="tabpanel" aria-labelledby="nav-camp-reports-tab">
								<?php echo $this->loadTemplate('reports'); ?>
							</div>

							<div class="tab-pane fade" id="camp_gallery" role="tabpanel" aria-labelledby="nav-camp-gallery-tab">
								<?php echo $this->loadTemplate("gallary_bs5"); ?>
							</div>

							<!-- <div class="tab-pane fade" id="additional_info" role="tabpanel" aria-labelledby="nav-additional-info-tab">
								<?php
								if ($this->form_extra) {
									$count = 0;
									$xmlFieldSets = array();

									if (!empty($this->formXml)) {
										foreach ($this->formXml as $k => $xmlFieldSet) {
											$xmlFieldSets[$count] = $xmlFieldSet;
											$count++;
										}
									}

									$itemData = new stdClass();
									$itemData->id = $this->cdata['campaign']->id;
									$itemData->client = 'com_jgive.campaign';
									$itemData->created_by = $this->cdata['campaign']->creator_id;

									$layout = new FileLayout('campaign.extrafields', JPATH_ROOT . '/components/com_jgive');
									echo $layout->render(array('xmlFormObject' => $xmlFieldSets, 'formObject' => $this->form_extra, 'itemData' => $itemData));
								}
								?>
							</div> 
						</div>-->
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-4 col-sm-5 col-12">
			<div class="cover">
				<div class="ticketBookBtn">
					<?php
						$btn_block = '';
						$class = '';
						$close_btn_style = '';

						if ($this->cdata['campaign']->donateBtnShowStatus == 0)
						{
						?>
						<div class="col-12 col-md-4 af-mb-10">
							<input type="button"
							class="btn btn-basic btn-donate btn-donate-90 af-br-0 btn-md disabled af-font-bold text-uppercase <?php echo $btn_block; ?>"
							style="<?php echo $close_btn_style; ?>"
							value="<?php echo (($this->cdata['campaign']->type == 'donation') ? Text::_('COM_JGIVE_DONATIONS_CLOSED') : Text::_('COM_JGIVE_INVESTMENTS_CLOSED'));?>"
							/>
						</div>
						<?php
						}
						elseif ($this->cdata['campaign']->donateBtnShowStatus == -1)
						{
					?>
					<div class="col-12 col-md-6 af-mb-10">
						<input type="button"
						class="btn btn-basic btn-md btn-donate btn-donate-90 af-br-0 disabled af-font-bold text-uppercase <?php echo $btn_block; ?>"
						style="<?php echo $close_btn_style; ?>"
						value="<?php echo Text::_("COM_JGIVE_WILL_START_SOON"); ?>"/>
					</div>
					<?php
						}
						elseif($this->cdata['campaign']->donateBtnShowStatus == 1)
						{
					?>
					<div class="col-12">
						<!--Working Campaign -->
						<form action="" method="post" name="donationform" id="donationform">
							<input type="hidden" name="cid" id="cid" value="<?php echo $this->cdata['campaign']->id;?>">

							<button type="submit" class="btn btn-primary af-font-bold btn-block btn-donate w-100 py-3" id="donate-now"
								title="<?php echo ($this->cdata['campaign']->type == 'donation') ? Text::_('COM_JGIVE_BUTTON_DONATE_TOOLTIP') : Text::_('COM_JGIVE_BUTTON_INVEST_TOOPTIP');?>">
								<?php echo strtoupper(($this->cdata['campaign']->type == 'donation') ? Text::_('COM_JGIVE_BUTTON_DONATE') : Text::_('COM_JGIVE_BUTTON_INVEST'));?>
							</button>
							<input type="hidden" name="option" value="com_jgive">
							<input type="hidden" name="task" value="donations.donate">
							<?php echo HTMLHelper::_('form.token'); ?>
						</form>
					</div>
					<?php
						}

						if ($this->enableReports
							&& $this->cdata['campaign']->creator_id == $this->cdata['otherData']->loggedUserId
							&& $this->cdata['otherData']->canEdit)
						{
					?>
					<div class="col-12 col-sm-7 col-md-6 af-mt-10">
						<form action="" method="post" name="reportform" id="reportform">
							<button type="submit" class="btn btn-primary af-font-bold btn-block"
							title="<?php echo Text::_('COM_JGIVE_BUTTON_CREATE_REPORT_TITLE'); ?>" >
								<?php echo strtoupper(Text::_('COM_JGIVE_BUTTON_CREATE_REPORT')); ?>
							</button>
							<input type="hidden" name="cid" id="cid" value="<?php echo $this->cdata['campaign']->id;?>">
							<input type="hidden" name="option" value="com_jgive">
							<input type="hidden" name="task" value="reportform.add">
							<?php echo HTMLHelper::_('form.token'); ?>
						</form>
					</div>
					<?php
						}
					?>
				</div>
				<div class="rrrr">
					<?php echo JHtml::_('content.prepare', '{loadposition related-donations	}'); ?>

				</div>
				<!-- <div class="amounts mt-4 shadow p-3">
					<h3 class="my-0">
						<strong><?php echo $jgiveFrontendHelper->getFormattedPrice($this->cdata['campaign']->amount_received);?></strong>
					</h3>
					<small class="text-muted">
					raised of <?php echo $jgiveFrontendHelper->getFormattedPrice($this->cdata['campaign']->goal_amount);?> <?php echo Text::_('COM_JGIVE_GOAL_AMOUNT_PH');?>
					</small>
					<div class="campaign-progress my-2">
						<?php
							$donated_per = 0;

							$goal_amount = (float) $this->cdata['campaign']->goal_amount;

							if (!empty($this->cdata['campaign']->amount_received) && $this->cdata['campaign']->goal_amount > 0)
							{
								$donated_per = ($this->cdata['campaign']->amount_received / $this->cdata['campaign']->goal_amount) * 100;
							}

							$donated_per = number_format((float) $donated_per, 2, '.', '');
						?>
						<div class="progress progress__info bs-none  af-mb-10">
							<div class="progress-bar bs-none progress-bar-success  progress__info--color"
							role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="50" style="width: <?php echo $donated_per . '%';?>">
							</div>
						</div>
					</div>
				</div> -->
				
				<!-- <div class="d-flex flex-row algin-items-center justify-content-between af-px-10 my-4 days-left">
					<div class="d-flex flex-row algin-items-center">
						<span class="fs-5">
							<?php
									$date_expire = 0;
									$curr_date = Factory::getDate()->Format(Text::_('Y-m-d'));
									$end_date  = Factory::getDate($this->cdata['campaign']->end_date)->Format(Text::_('Y-m-d'));

									if ($curr_date > $end_date)
									{
										$date_expire = 1;
									}

									$time_curr_date  = strtotime($curr_date);
									$time_end_date   = strtotime($this->cdata['campaign']->end_date);
									$interval        = ($time_end_date - $time_curr_date);

									$days_left = floor($interval / (60 * 60 * 24));

									$days = '';
									$lable = Text::_('COM_JGIVE_DAYS_LEFT');

									if ((int) ($time_curr_date) && (int) ($time_end_date))
									{
										$days = Text::_('COM_JGIVE_DAYS_LEFT');
									}

									if ($date_expire)
									{
										$days = -1;
									}
									elseif((int) ($time_curr_date) && (int) ($time_end_date))
									{
										if ((int) $days_left == 0 )
										{
											
											$days = 1;
										}
										else
										{
											$days = $days_left > 0 ?  $days_left : -1;
										}
									}
							?>
							<?php
							if ($days === "No" || $days === "NA" || $days === -1)
							{
								echo Text::_('COM_JGIVE_CAMPAIGN_CLOSED');
							}
							else
							{
							?>
							<i class="far fa-clock"></i>
							<?php echo $days.' days left'?>
							
							<?php 
							}?>
						</span>
					</div>
					<div class="d-flex flex-row algin-items-baseline">
						<span class="blue-text fs-5"><i class="fas fa-user"></i>
						<?php echo htmlspecialchars($this->cdata['campaign']->totalNoOfDonors, ENT_COMPAT, 'UTF-8'); ?>
						<span class="small mt-1 ms-1"><?php echo ($this->cdata['campaign']->type == 'donation') ? 'Supporters' : 'Investors';?></span>
					</div>
					
				</div>
				<div class="pramother shadow bg-white p-3">
					<h4 class=""><strong>Top Donors</strong></h4>
					<hr class="my-2">
					<div class="">
						<ul class="list-group list-group-flush">
							<li class="list-group-item py-3 fs-5"><i class="fa fa-user me-2"></i>Vaibhav Shinde</li>
							<li class="list-group-item py-3 fs-5"><i class="fa fa-user me-2"></i>Amol Patil</li>
							<li class="list-group-item py-3 fs-5"><i class="fa fa-user me-2"></i>Rajah Prince</li>
							<li class="list-group-item py-3 fs-5"><i class="fa fa-user me-2"></i>Kirtikumar Pawar</li>
							<li class="list-group-item py-3 fs-5"><i class="fa fa-user me-2"></i>Poonam Baravkar</li>
						</ul>
					</div>
				</div> -->
			</div>
		</div>
	</div>
</div>
<style>
.body-innerwrapper {
    overflow-x: unset;
}
</style>