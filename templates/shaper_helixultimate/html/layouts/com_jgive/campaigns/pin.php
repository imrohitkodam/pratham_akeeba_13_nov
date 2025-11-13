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
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

HTMLHelper::_('bootstrap.tooltip');
$campaign = (object) $displayData;
// echo "<pre>";print_r($campaign);
//         die; 
$otherData = $displayData['otherData'];
$document = Factory::getDocument();
HTMLHelper::_('stylesheet', 'media/com_jgive/css/jgive_bs3.css');

$campaignDetailUrl = Uri::root() . substr(
JRoute::_('index.php?option=com_jgive&view=campaign&layout=default&id=' . (int) $campaign->id . '&Itemid=' . $otherData['allCampaignsItemid']),
strlen(Uri::base(true)) + 1
);
$campImg = Uri::root() . 'media/com_jgive/images/default_campaign.png';

if (!empty($displayData['image']))
{
	if ($displayData['params']['front_campaign_pin_view'] == 'media')
	{
		$campImg = $displayData['image']->media;
	}
	elseif($displayData['params']['front_campaign_pin_view'] == 'media_s')
	{
		$campImg = $displayData['image']->media_s;
	}
	elseif($displayData['params']['front_campaign_pin_view'] == 'media_l')
	{
		$campImg = $displayData['image']->media_l;
	}
	else
	{
		$campImg = $displayData['image']->media_m;
	}
}

$campaign->title = htmlspecialchars($campaign->title, ENT_COMPAT, 'UTF-8');
?>

<div class="pin border-gray af-bg-faded1">
	<!--<a class="af-d-block af-bg-center af-bg-contain af-bg-repn af-embed-responsive af-responsive-embed-16by9 h-auto camp-img" href="<?php echo $campaignDetailUrl;?>"
	title="<?php echo $campaign->title;?>"
	style="background-image:url('<?php echo $campImg;?>');">
	</a>-->
	<a class="af-d-block  camp-img" href="<?php echo $campaignDetailUrl;?>"
	title="<?php echo $campaign->title;?>">
	<img src="<?php echo $campImg;?>">
	</a>
	<div class="p-2">
		<div class="pin_img border-b3 position-relative">
			
			<div class="campaign-category">
				<div class="d-flex justify-content-between">
					<div>
						<?php
							if ($campaign->featured == 1)
							{
							?>
								<span><i class="fa fa-star" aria-hidden="true"></i></span>
							<?php
							}
						?>
					</div>
					
					<span><?php echo $campaign->cat_name;?></span>
				</div>
				
			</div>
			
		</div>
		<div class="pin__title af-p-10">
			<?php
			if (strlen($campaign->title) > 35)
			{
			?>
				<h5 class="text-uppercase af-mb-0 af-font-bold af-mt-5">
					<a href="<?php echo  $campaignDetailUrl;?>" title="<?php echo $campaign->title;?>">
						<?php echo $campaign->title;?>
						<!-- <?php
							if ($campaign->featured == 1)
							{
							?>
								<span><i class="fa fa-star pull-right" aria-hidden="true"></i></span>
							<?php
							}
						?> -->
					</a>
				</h5>
			<?php
			}
			else
			{
			?>
				<h5 class="text-uppercase af-mb-0 af-font-bold af-mt-5">
					<a href="<?php echo  $campaignDetailUrl;?>" title="<?php echo $campaign->title;?>">
						<?php echo $campaign->title;?>
						<!-- <?php
							if ($campaign->featured == 1)
							{
							?>
								<span><i class="fa fa-star pull-right" aria-hidden="true"></i></span>
							<?php
							}
						?> -->
					</a>
				</h5>
			<?php
			}
			?>
		</div>
		<div class="campaign-description af-px-10 mb-2">
			<!-- <?php
			$longDiscription = strip_tags($campaign->long_description);
			if (strlen($longDiscription) > 130)
			{
				?>
				<p class="aaa">				
					<?php// echo $longDiscription;?>				
				</p>
			<?php
			}
			else{
				?>
				<p class="aaaa">				
					<?php// echo $longDiscription;?>
				</p>
			<?php
				}

			?> -->
			<?php
			$shortDiscription = strip_tags($campaign->short_description);
			?>
			<p class=""><?php echo $shortDiscription;?> </p>
			<p class="fw-bolder"><a href="<?php echo  $campaignDetailUrl;?>" class="text-decoration-none">Read More</a></p>
		</div>

		<div class="campaign-goal-amount af-px-10">
			<div class="my-2">
				<span class="blue-text fs-5 fw-bold">₹<?php echo round($campaign->amount_received); ?></span>
				<span class="small text-muted">Out of </span><span class="small text-muted">₹<?php echo round($campaign->goal_amount); ?></span>
			</div>
		</div>
		<div class="campaign-progress af-px-10">
			<?php
				$donated_per = 0;

				$goal_amount = (float) $campaign->goal_amount;

				if (!empty($campaign->amount_received) && $goal_amount > 0)
				{
					$donated_per = ($campaign->amount_received / $campaign->goal_amount) * 100;
				}

				$donated_per = number_format((float) $donated_per, 2, '.', '');
			?>
			<div class="progress progress__info bs-none  af-mb-10">
				<div class="progress-bar bs-none progress-bar-success  progress__info--color"
				role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="50" style="width: <?php echo $donated_per . '%';?>">
				</div>
			</div>
		</div>
	
		<div class="d-flex flex-row algin-items-center justify-content-between af-px-10 my-3 days-left">
			<div class="d-flex flex-row algin-items-center">
				<span class="">
					<?php
						// Calculate days left
							$date_expire = 0;
							$curr_date = Factory::getDate()->Format(Text::_('Y-m-d'));
							$end_date  = Factory::getDate($campaign->end_date)->Format(Text::_('Y-m-d'));

							if ($curr_date > $end_date)
							{
								$date_expire = 1;
							}

							$time_curr_date  = strtotime($curr_date);
							$time_end_date   = strtotime($campaign->end_date);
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
									// Only one day left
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
					<?php //echo Text::_('COM_JGIVE_LAYOUT_DAYS'); ?>
					<?php //echo Text::_('COM_JGIVE_DAYS__REMAINING');
					}?>
				</span>
			</div>
			<div class="d-flex flex-row algin-items-baseline">
				<span class="blue-text"><i class="fas fa-user"></i>
				<?php echo $displayData['campaignDonorsCount'];?></span>
				<span class="small text-muted mt-1 ms-1"><?php echo ($campaign->type == 'donation') ? 'Supporters' : 'Investors';?></span>
			</div>
			<!--<div>
				<span class="text-capitalize af-mt-5 blue-text">
					<?php echo ($campaign->type == 'donation') ? 'Doners Supoorting This Project' : Text::_('COM_JGIVE_INVESTORS');?>
				</span>
			</div>-->
		</div>
	
		<div class="row border-top border-bottom mx-0 text-center campaign-date">
			<div class="col-6 border-end ">
				<div class="started-on-date mt-2">
					<p class="started-on text-uppercase small text-muted mb-1"> Started On</p>
					<p class="blue-text small mb-2"><?php echo date('Y-m-d', strtotime($campaign->start_date)); ?></p>

				</div>
			</div>
			<div class="col-6">
				
				<div class="ended-on-date text-uppercase mt-2">
					<p class="ended-on mb-1 small text-muted">Ended On</p>
					<p class="blue-text small mb-2"><?php echo date('Y-m-d', strtotime($campaign->end_date)); ?></p>

				</div>
			</div>
		</div>
		<?php
		if ($campaign->success_status == 1)
		{
		?>
			<div class="af-relative">
				<span class="pin__rubberStamp af-font-bold af-absolute pin__rubberStampText af-p-5 af-br-10">
					<?php echo Text::_('COM_JGIVE_SUCCESS_STAMP'); ?>
				</span>
			</div>
		<?php
		}?>
	
		<div class="af-px-10">
			<div class="list-unstyled text-center mt-2 text-blue">
				<!-- <?php
					$donated_per = 0;

					$goal_amount = (float) $campaign->goal_amount;

					if (!empty($campaign->amount_received) && $goal_amount > 0)
					{
						$donated_per = ($campaign->amount_received / $campaign->goal_amount) * 100;
					}

					$donated_per = number_format((float) $donated_per, 2, '.', '');
				?> -->
				<!-- <li><h4 class="af-font-bold af-mb-10"><?php //echo $donated_per;?>%</h4></li> -->
				<!-- <li>
					<div class="progress progress__info bs-none af-mb-10">
						<div class="progress-bar bs-none progress-bar-success  progress__info--color"
						role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="50" style="width: <?php echo $donated_per . '%';?>">
						</div>
					</div>
				</li> -->
				<!-- <li>
					<h6 class="af-mt-10">
					<?php
						// Calculate days left
							$date_expire = 0;
							$curr_date = Factory::getDate()->Format(Text::_('Y-m-d'));
							$end_date  = Factory::getDate($campaign->end_date)->Format(Text::_('Y-m-d'));

							if ($curr_date > $end_date)
							{
								$date_expire = 1;
							}

							$time_curr_date  = strtotime($curr_date);
							$time_end_date   = strtotime($campaign->end_date);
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
									// Only one day left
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
					<?php echo $days;?>&nbsp;
					<?php echo Text::_('COM_JGIVE_LAYOUT_DAYS'); ?>&nbsp;
					<?php echo Text::_('COM_JGIVE_DAYS__REMAINING');
					}?>
					</h6>
				</li> -->

				
			</div>
			<div class="row af-mb-10 my-3">
				<div class="col-12 text-center">
					<?php
					if ($campaign->donteButtonStatusFlag == 0)
					{
					?>
						<input type="button"
							class="btn btn-default btn-donate w-100 disabled"
							value="<?php echo (($campaign->type == 'donation') ? Text::_('COM_JGIVE_DONATIONS_CLOSED') : Text::_('COM_JGIVE_INVESTMENTS_CLOSED'));?>"/>
					<?php
					}
					elseif ($campaign->donteButtonStatusFlag == -1)
					{
					?>
						<input type="button"
							class="btn btn-default btn-donate w-100 disabled"
							value="<?php echo Text::_("COM_JGIVE_WILL_START_SOON"); ?>"/>
					<?php
					}
					elseif($campaign->donteButtonStatusFlag == 1)
					{
					?>
					<form action="" method="post" name="donationform" id="donationform">
						<input type="hidden" name="cid" id="cid" value="<?php echo (int) $campaign->id;?>">
							<button type="submit" class="btn btn-primary btn-donate w-100" id="allcampdonate"
								title="<?php echo ($campaign->type == 'donation') ? Text::_('COM_JGIVE_BUTTON_DONATE_TOOLTIP') : Text::_('COM_JGIVE_BUTTON_INVEST_TOOPTIP');?>">
								<?php echo ($campaign->type == 'donation') ? Text::_('COM_JGIVE_BUTTON_DONATE') : Text::_('COM_JGIVE_BUTTON_INVEST');?>
							</button>
						<input type="hidden" name="option" value="com_jgive">
						<input type="hidden" name="task" value="donations.donate">
					</form>
					<?php
					}
					?>
				</div>
				<!--<div class="col-12">
					<a href="<?php echo  $campaignDetailUrl;?>" title="<?php echo $campaign->title;?>" class="btn btn-primary btn-donate w-100">
						Details
						
					</a>
				</div>-->
			</div>
		</div>
	</div>
</div>
<div class="clearfix"></div>
