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
defined('_JEXEC') or die();

use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\HTML\HTMLHelper;

HTMLHelper::_('bootstrap.renderModal', 'a.modal');
HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('bootstrap.tooltip');
// HTMLHelper::_('formbehavior.chosen', 'select');

// Fetched data
$cdata     = $this->cdata;
$pagetitle = ($this->campaignFlag) ? Text::sprintf('COM_JGIVE_CHECKOUT_TITLE', $this->cdata['campaign']->title) : Text::sprintf('COM_JGIVE_CHECKOUT_TITLE_INVESTMENT', $this->cdata['campaign']->title);

$document = Factory::getDocument();
$document->setTitle($pagetitle);

$jgiveFrontendHelper = new jgiveFrontendHelper;
$show_selected_fields_on_donate = $this->params->get('show_selected_fields_on_donation');
$donationfield = array();
$show_field = 0;
$donation_anonym = 0;

?>
<script>
	const jgiveBaseUrl = '<?php echo Uri::root();?>';
</script>
<?php
if ($show_selected_fields_on_donate)
{
	$donationfield = $this->params->get('donationfield');

	if (isset($donationfield))
	{
		if (in_array("donation_anonym", $donationfield))
		{
			$donation_anonym = 1;
		}
	}
}
else
{
	$show_field = 1;
}
?>
<script type="text/javascript">
techjoomla.jQuery(document).ready(function () {
	var state = '',
	city = '',
	category = '';

	<?php
	$jgive_state = $this->session->get('JGIVE_state', '');
	$jgive_city = $this->session->get('JGIVE_city', '');

	if (!empty($jgive_state)) {
		?>
		state = "<?php echo $this->session->get('JGIVE_state', ''); ?>";
		<?php
	}

	if (!empty($jgive_city)) {
		?>
		city = "<?php echo $this->session->get('JGIVE_city', ''); ?>";
		<?php
			} ?>
	com_jgive.UI.Common.generateStates('jform_country', 0, state, city);


	jQuery('#jform_state').change( function() {
		com_jgive.UI.Common.generateCitys('jform_country' , '');
	});
})


document.addEventListener('DOMContentLoaded', function() {
    // Check if current URL matches the payment page
    if (window.location.href.indexOf("/campaigns/donations/payment/16") !== -1) {
        var backBtn = document.getElementById("gotoBackButton");
        if (backBtn) {
            backBtn.style.display = "none";
        }
    }
  	document.getElementById("loader").style.display = "none";
});

</script>
<div id="jgiveWrapper">
	 <!-- Loader -->
	<div id="loader">
		<div class="spinner"></div>
	</div>
	<div class="<?php echo COM_JGIVE_WRAPPAER_CLASS;?> shadow1 p-sm-3">
		<div id="jgive_content py-5 my-3" class="container">
		<!-- <div class="mb-2">
			<button class="back-arrow border-0 bg-transparent" type="button" id="gotoBackButton" aria-label="Go back">
				<i class="fa fa-angle-left af-pr-5 af-font-bold"></i>
				Back
			</button>
		</div> -->
			<div class="custom-head">
				<h3><?php echo ($this->campaignFlag) ? Text::_("COM_JGIVE_DONATE_TO"): Text::_("COM_JGIVE_INVEST_TO"); ?></h3>
			</div>
			
			<header class="mt-3 pagetitle">
				<div class="page-header center page-form-head">
					<h3 itemprop="name">
						<?php //echo ($this->campaignFlag) ? Text::_("COM_JGIVE_DONATE_TO"): Text::_("COM_JGIVE_INVEST_TO"); ?>
						<?php echo $this->cdata['campaign']->title; ?>
					</h3>
				</div>
			</header>

			<form action="" method="post" id="payment_quick" name="payment_quick" class="form-validate form-vertical paymentformstart" enctype="multipart/form-data">
				<!-- Edit order button -->
				<!-- <button
					id="jgive_edit_button"
					type="button"
					class="btn btn-defaultbtn-medium btn-primary jgive_edit_button pull-right"
					onclick="jgive.donations.editDetails()">
					<span ><i class="fa fa-pencil-square-o"></i><?php echo Text::_("COM_JGIVE_EDIT");?></span>
				</button> -->

				<div class="clearfix"></div>

				<!-- Edit amount & other details fields -->
				<div id="jgive_form_field">
					<div id="jgive_disabled_fields" class="row mt-2">

						<aside class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<div class="row">
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="form-group row mb-sm-2 mb-1">
										<label label-default class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_DONOR_NAME_TP');?>">
										Full Name <span class="star">&nbsp;*</span>
										</label>
										<div class="col-md-8">
											<input type="text"
												id="user_first_last_name"
												name="user_first_last_name"
												title="<?php echo Text::_("COM_JGIVE_FIRST_LAST_NAME");?>"
												placeholder="As per PAN card for receipt"
												value="<?php echo $this->session->get('JGIVE_user_first_last_name');?>"
												oninput="this.value = this.value
                         						 .replace(/[^a-zA-Z\s]/g, '')        // allow only alphabets + spaces
                          						 .replace(/\s+/g, ' ')               // collapse multiple spaces
                          						 .replace(/\b\w/g, char => char.toUpperCase());"
												class="required form-control"
												required
												tabindex="1" />
										</div>
									</div>
								 
									<div class="form-group row mb-sm-2 mb-1">
										<label label-default class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_DONOR_EMAIL_TP');?>">
										<?php echo Text::_("COM_JGIVE_EMAIL");?> <span class="star">&nbsp;*</span>
										</label>
										<div class="col-md-8">
											<input type="email"
												id="paypal_email"
												name="paypal_email"
												title="<?php echo Text::_("COM_JGIVE_EMAIL");?>"
												placeholder="We’ll send your donation receipt here"
												value="<?php echo $this->session->get('JGIVE_paypal_email');?>"
												class="required form-control"
												required
												tabindex="3" />
										</div>
									</div>
									<div class="form-group row mb-sm-2 mb-1">
										<label label-default class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_COUNTRY_TOOLTIP');?>">
											Country
											</label>
										<div class="col-md-8">
												<?php
													$sessionCountryId = $this->session->get('JGIVE_country', '99');
													$default = null;

													if (isset($sessionCountryId)) {
														$default = $this->session->get('JGIVE_country', '99');
													} else {
														$default = $this->default_country;
													}

													$options = array();
													$options[] = HTMLHelper::_('select.option', '', Text::_('COM_JGIVE_COUNTRY'));

													foreach ($this->countries as $key => $value) {
														$country = $this->countries[$key];
														$id = $country['id'];
														$value = $country['country'];
														$options[] = HTMLHelper::_('select.option', $id, $value);
													}

													echo $this->dropdown = HTMLHelper::_(
														'select.genericlist',
														$options,
														'country',
														'aria-invalid="false" tabindex="5" 
														class="input-large form-select disabled" onchange="com_jgive.UI.Common.generateStates(id,0,\'' .
														$this->session->get('JGIVE_state', '') . '\',\'' . $this->session->get('JGIVE_city', '') . '\')"',
														'value',
														'text',
														$default,
														'jform_country'
													);

													?>
										</div>
									</div>
									
									<div class="form-group row mb-sm-2 mb-1">
										<label label-default class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_STATE_TOOLTIP');?>">
											<?php echo Text::_('COM_JGIVE_STATE'); ?>
										</label>
										<div class="col-md-8">
											<select name="state" id="jform_state" class="input-large form-select" tabindex="7"></select>
										</div>
										
									</div>
									<div class="form-group row mb-sm-2 mb-1">
										<label label-default class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_CITY_TOOLTIP');?>">
											<?php echo Text::_('COM_JGIVE_CITY'); ?>
										</label>
										<div class="col-md-8">
											<select name="city" id="jform_city" class="input-large form-select" tabindex="9"></select>
										</div>
									</div>
															
								</div>
								<div class="col-lg-6 col-sm-12 col-12">
									<div class="form-group row mb-sm-2 mb-1">
										<label label-default class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_PHONE_TOOLTIP');?>">
											Mobile Number<span class="star">&nbsp;*</span>
											</label>
										<div class="col-md-8">
											<!--<input type="numberjform_city"
												id="phone"
												name="phone"
												min="10"
												max="10"
												title="<?php echo Text::_("COM_JGIVE_PHONE_TOOLTIP");?>"
												placeholder="Mobile"
												value="<?php echo $this->session->get('JGIVE_phone');?>"
												class="required form-control"
												required
												tabindex="2" />-->
												<input type="text"
												id="phone"
												name="phone"
												maxlength="10"
												pattern="\d{10}"
												title="Please enter a valid 10-digit mobile number."
												placeholder="10-digit number, no country code needed"
												value="<?php echo $this->session->get('JGIVE_phone');?>"
												class="required form-control"
												required
												aria-required="true"
												tabindex="2"
												inputmode="numeric" />
										</div>
									</div>
									<div class="form-group row mb-sm-2 mb-1">
										<label label-default class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_ADDRESS');?>">
											<?php echo Text::_("COM_JGIVE_ADDRESS");?>
											<span class="star">&nbsp;*</span>
										</label>
										<div class="col-md-8">
											<input type="text"
												id="address"
												name="address"
												title="<?php echo Text::_("COM_JGIVE_ADDRESS");?>"
												
												value="<?php echo htmlspecialchars($this->session->get('JGIVE_address', ''), ENT_COMPAT, 'UTF-8'); ?>"
												class="form-control required"
												required
												tabindex="4" />
										</div>
									</div>
									<div class="form-group row mb-sm-2 mb-1">
										<label label-default class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_ZIP_PH');?>">
										<?php echo Text::_('COM_JGIVE_ZIP'); ?>
											</label>
										<div class="col-md-8">
											<input type="text" id="zip" name="zip" class="form-control"
												value="<?php echo $this->session->get('JGIVE_zip', ''); ?>"
												minlength="6"
												maxlength="6"
       											inputmode="numeric"
       										    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,6);"
												tabindex="6" />
										</div>
									</div>

									<div class="form-group row mb-sm-2 mb-1">
										<label class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_ENTER_AMOUNT_TP');?>">
											
												<?php echo Text::_("COM_JGIVE_ENTER_AMOUNT");?>
											
										</label>
										<div class="col-md-8">
											<div class="input-group">
												<span class="input-group-text" id="basic-addon1">
													<?php echo $this->currencySymbol;?>
												</span>
												<?php
													// Minimum donation amount
													$predefinedAmount = $minAmount = 0;
													$campaignId = $this->input->get('cid', 0, 'INT');

													if (!empty( $cdata['campaign']->minimum_amount))
													{
														$predefinedAmount = $minAmount = $cdata['campaign']->minimum_amount;
													}

													// Get selected giveback amount
													if (!empty($this->giveback_id))
													{
														foreach ($this->campaignGivebacks as $giveback)
														{
															if ($this->giveback_id == $giveback->id)
															{
																$predefinedAmount = $giveback->amount;
																break;
															}
														}
													}
												?>
												<input type="number"
													class="jgive-amount-field form-control"
													id="donation_amount"
													name="donation_amount"
													onkeyup="com_jgive.UI.Donation.updatePlatformFee(this, <?php echo $campaignId;?>); jgiveCommon.validateAmountAsPerCurrency(this, '<?php echo $this->params->get('allow_pan_verification'); ?>', <?php echo $this->params->get('pan_amount_limit'); ?>);"
													title="<?php echo Text::_("COM_JGIVE_ENTER_AMOUNT_TP");?>"
													placeholder="Minimum donation: ₹500"
													min="<?php echo $minAmount; ?>"
													value="<?php echo floatval($predefinedAmount); ?>"
													class="required form-control"
													style="height:inherit;"
													required
													tabindex="8" />
											</div>
										</div>
									</div>
									<div class="form-group row mb-sm-2 mb-1 pan <?php if($this->params->get('pan_amount_limit') < $this->params->get('pan_amount_limit')) { ?> hidden <?php } ?>"">
										<label class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_ENTER_PAN_TP');?>">
												<?php echo Text::_("COM_JGIVE_ENTER_PAN");?><span class="star">&nbsp;*</span>
										</label>
										<div class="col-md-8">
											<div class="input-group">
												<input type="text"
													class="form-control required"
													id="pannumber"
													name="pannumber"
													title="<?php echo Text::_("COM_JGIVE_ENTER_PAN_TP");?>"
													placeholder="Required for 80G tax exemption in India"
													value="<?php echo htmlspecialchars($this->session->get('JGIVE_pannumber', ''), ENT_COMPAT, 'UTF-8');?>"
													minlength="10"
													maxlength="10"
													oninput="this.value = this.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().slice(0,10);"
													style="height:inherit;"
													onchange="jgive.donations.checkPANValidation()" 
													tabindex="10" />
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-12 mt-3">
									<div class="form-check">
										<input class="form-check-input" type="checkbox" id="flexCheckDefault" tabindex="11">
										<label class="form-check-label form-label form-check-data" for="flexCheckDefault">
											<?php echo Text::sprintf('COM_JGIVE_ACCEPT_TERMS_CONDITION', JUri::root().'terms-and-conditions');?>
										</label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="checkbox" id="flexCheckDefault" tabindex="11">
										<label class="form-check-label form-label form-check-data" for="flexCheckDefault">
											<?php echo Text::sprintf('COM_JGIVE_ACCEPT_AGREE_CONDITION', JUri::root().'terms-and-conditions');?>
										</label>
									</div>
									<p class="contribute-data mb-0"> Your contributions are eligible for up to 50% tax beneﬁt under Section 80G, as Pratham
									Education Foundation is registered as a non-proﬁt organization.</p>
									</div>
								</div>
							</div>

							<div class="paymentmethods py-2 my-3" >
								<div class="d-flex flex-wrap justify-content-center align-items-center gap-4">
									<img src="/images/rupay.png" alt="Payment Methods" class="img-fluid" style="max-height: 54px;">
									<img src="/images/upi.png" alt="Payment Methods" class="img-fluid" style="max-height: 34px;">
									<img src="/images/visa.webp" alt="Payment Methods" class="img-fluid" style="max-height: 18px;">
									<img src="/images/Mastercard.png" alt="Payment Methods" class="img-fluid" style="max-height: 30px;">
								</div>
								<p class="majorpayments text-secondary text-center mb-0">We accept all major payment methods</p>
							</div>
        

						</aside>
						<aside class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							
							<?php
							$feeMode = $this->params->get('fee_mode', 'inclusive', 'string');
							$sendPaymentsToOwner = $this->params->get('send_payments_to_owner');

							if (!$sendPaymentsToOwner && $feeMode == 'exclusive')
							{
								$exclusiveFeeOptional = $this->params->get('exclusive_fee_optional', '0', 'string');
								$predefinedPlatformFee = 0;
							?>
								<div class="form-group row">
								<?php
								if ((int) $exclusiveFeeOptional === 1)
								{
								?>
									<input 
											type="checkbox" 
											id="exclusive_platform_fee" 
											name="exclusive_platform_fee" 
											checked="checked" 
											onclick="com_jgive.UI.Donation.changePlatformFee();"/>
								<?php
								}?>
									<?php echo Text::_("COM_JGIVE_PLATFORM_FEE_PART1")?>
									<?php echo $this->currencySymbol?>
									<span id="platform_fee"><?php echo $predefinedPlatformFee?></span>
									<?php echo Text::_("COM_JGIVE_PLATFORM_FEE_PART2")?>
								</div>
								<?php
							}
							?>
							<div class="form-group row mt-2 d-none">
								<?php
								if ($cdata['campaign']->type == "donation")
								{
									if ($show_field == 1 || $donation_anonym == 0 )
									{
									?>
									<label class="form-label col-md-4" title="<?php echo Text::_('COM_JGIVE_DONATE_ANONYMOUSLY_TOOLTIP');?>">
										<strong>
											<?php echo Text::_("COM_JGIVE_DONATE_ANONYMOUSLY");?>
										</strong>
									</label>
									<div class="col-md-8 radio">
										<label class="radio inline">
											<input type="radio" name="annonymousDonation" id="annonymousDonation1" value="1" >
												<?php echo Text::_('COM_JGIVE_YES');?>
										</label>
										<label class="radio inline">
											<input type="radio" name="annonymousDonation" id="annonymousDonation2" value="0" checked>
												<?php echo Text::_('COM_JGIVE_NO');?>
										</label>
									</div>
									<?php
									}
								}
								?>
							</div>
							<?php
							if ($this->params->get('terms_condition') && $this->params->get('payment_terms_article'))
							{
								$link = Route::_(
									Uri::root() . "index.php?option=com_content&view=article&id=" .
									$this->params->get('payment_terms_article') . "&tmpl=component"
								);
								?>
								<div class="form-group row">
									<label class="">
										<input type="checkbox" id="terms_condition" name="terms_condition"/>
										<?php  echo Text::_('COM_JGIVE_DONATION_ACCEPT_USER_TERMS_CONDITIONS_FIRST'); ?>
										<a rel="{handler: 'iframe', size: {x: 600, y: 600}}" href="<?php echo $link;?>"
										class="modal" />
											<?php echo Text::_('COM_JGIVE_DONATION_PRIVACY_POLICY');?>
										</a>
										<?php echo Text::_('COM_JGIVE_DONATION_ACCEPT_USER_TERMS_CONDITIONS_LAST'); ?>
									</label>
								</div>
								<?php
							}
							?>
						</aside>
						<?php
						if (count($this->campaignGivebacks))
						{
							if ($this->givebacksAvailable)
							{
							?>
								<div id="jgive_givebacks" class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
									<h4><?php echo Text::_("COM_JGIVE_SELECT_YOUR_GIVEBACK");?></h4>

									<div class="radio">
										<label>
											<input alt="0.00"
												type="radio"
												name="givebacks"
												value="0"
												title="<?php echo Text::_("COM_JGIVE_NO_GIVEBACK_TITLE"); ?>"
												onclick="jgive.donations.populateSelected_GivebackAmount(<?php echo $minAmount;?>, this)" />
												<?php echo Text::_("COM_JGIVE_THANKS_MSG"); ?>
										</label>
									</div>
									<?php
									foreach ($this->campaignGivebacks as $giveback)
									{
										if ($giveback->sold_giveback < $giveback->total_quantity)
										{
											$checked = "";
											$class = "";

											// Highlight selected giveback
											if ($this->giveback_id == $giveback->id)
											{
												$checked = ' checked="checked" ';
												$class = " jgive_active ";
											} ?>
											<div class="radio">
												<label>
													<input alt="<?php echo $giveback->amount; ?>"
														type="radio"
														name="givebacks"
														value="<?php echo $giveback->id; ?>"
														<?php echo $checked; ?>
														onclick="jgive.donations.populateSelected_GivebackAmount(<?php echo $giveback->amount; ?>, this)"
															/>
													<strong>
														<?php
														echo (!empty($giveback->title)) ? htmlspecialchars($giveback->title, ENT_COMPAT, 'UTF-8') : $jgiveFrontendHelper->getFormattedPrice($giveback->amount);
														?>
													</strong> &nbsp;

													<?php echo !empty($giveback->description) ? htmlspecialchars($giveback->description, ENT_COMPAT, 'UTF-8') : Text::_("COM_JGIVE_NO_DESC_AVAILABLE"); ?>
												</label>
											</div>
										<?php
										}?>

									<?php
									} ?>
								</div>
							<?php
							}
						}
						?>
					</div>
					<div class="clear-fix"></div>
					<!-- <hr/> -->
				</div>
				<footer id="jgive_footer">
					<div class="form-group row d-none">
						<?php
							$select = array();
							$gateways = array_merge($select, $this->gateways);
							$gateways = array_filter($gateways);
							$displayLabel = (count($gateways) == 1) ? "hide" : "";

							// If only one geteway then keep it as selected
							if (count($gateways) >= 1)
							{
								// Id and value is same
								$default = $gateways[0]->id;
							}
						?>
						<label label-default class="form-label col-md-4 <?php echo $displayLabel?>"
						title="<?php echo Text::_("COM_JGIVE_SELECT_PAYMENT_METHOD_TP");?>">
							<strong>
								<?php echo Text::_("COM_JGIVE_SELECT_PAYMENT_METHOD");?>
								<span class="star">&nbsp;*</span>
							</strong>
						</label>

						<div class="radio">
							<?php
							if (empty($this->gateways))
							{
								echo Text::_('COM_JGIVE_NO_PAYMENT_GATEWAY');
							}
							elseif (count($this->gateways) == 1)
							{
								?>
								<label class="radio-inline hide">
									<input type="radio" 
									name="gateways" id="jgive_<?php echo $this->gateways[0]->id; ?>" 
									value="<?php echo $this->gateways[0]->id;?>" 
									checked><?php echo $this->gateways[0]->name;?>
								</label>
							<?php
							}
							else
							{
								foreach ($this->gateways as $gateway)
								{
								?>
									<label class="radio-inline">
										<input type="radio" name="gateways"
										id="jgive_<?php echo $gateway->id; ?>"
										value="<?php echo $gateway->id; ?>">
										<?php echo $gateway->name; ?>
									</label>
								<?php
								}
							}
							?>
						</div>
					</div>
					<button type="button"
						id="jgive_continue_btn"
						class="btn btn-large btn-primary  d-none"
						onclick="jgive.donations.placeQuickPayment()"
						>
						<?php echo Text::_("COM_JGIVE_COUNTINUE_NEXT_STEP"); ?>
						<i class="fa fa-chevron-right"></i>
					</button>
					<div class="clearfix"></div>
				</footer>

				<input type="hidden" name="option" value="com_jgive" />
				<input type="hidden" name="view" value="donations" />
				<input type="hidden" name="task" value="donations.placeOrder" />
				<input type="hidden" name="cid" value="<?php echo $this->input->get('cid', '', 'INT');?>" />
				<input type="hidden" name="Itemid" value="<?php echo $this->input->get('Itemid', '', 'INT');?>"/>
				<input type="hidden" name="userid" id="userid" value="<?php echo !empty($this->user->id) ? $this->user->id : 0; ?>">
				<input type="hidden" name="order_id" id="order_id" value="0" />
				<input type="hidden" name="platform_fee" id="platform_fee_value" value="0" />
				<input type="hidden" name="account" value="guest" />
				<?php echo HTMLHelper::_('form.token'); ?>
			</form>
			<div id="payment_tab_table_html" class="d-none"></div>
			<div id="firstPayNowButton" class="">
                <div class="row justify-content-center">
                    <div class="col-sm-4 col-12 text-center">
                        <button class="btn-donate btn btn-sm w-75 py-2 btndonateNow" tabindex="12">DONATE NOW</button>
                    </div>
                </div>
            </div>
		</div>
	</div>
</div>

<script>
	var jgive_baseurl = "<?php echo Uri::root(); ?>";
	var minimum_amount = "<?php echo $cdata['campaign']->minimum_amount;?>";
	minimum_amount = parseInt(minimum_amount);
	var send_payments_to_owner = "<?php echo $this->params->get('send_payments_to_owner');?>";
	var commission_fee = "<?php echo $this->params->get('commission_fee');?>";
	var fixed_commissionfee = "<?php echo $this->params->get('fixed_commissionfee');?>";
	var allowPanVerification = "<?php echo $this->params->get('allow_pan_verification');?>";
	var panAmountLimit = "<?php echo $this->params->get('pan_amount_limit');?>"	
	var givebackDetails = <?php echo !empty($this->campaignGivebacks) ? json_encode($this->campaignGivebacks, 1) : 0;?>;
	var donationTermsCondition = <?php echo $this->params->get('terms_condition')?>;
	var donationTermsConditionArticle = <?php echo $this->params->get('payment_terms_article')?>;
	var cid = <?php echo $this->input->get('cid', 0, 'INT')?>;
	jgive.donations.init();
</script>
<script>
jQuery(document).ready(function() {
	var previousPage = "<?php echo !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : Uri::base(); ?>";

    jQuery('#gotoBackButton').click( function(e) {
		e.preventDefault(); // Prevent any default behavior if it's a link/button
        if (previousPage) {
            window.location.href = previousPage;
        }
    });
});


</script>
<script>
document.getElementById('phone').addEventListener('input', function (e) {
    this.value = this.value.replace(/[^0-9]/g, ''); // Allow only digits
});
</script>
