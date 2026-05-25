{*
	* @File: unipayment.tpl
	* @Author: Ilko Ivanov
	* @Author e-mail: ilko.iv@gmail.com
	* @Publisher: Avalon Ltd
	* @Publisher e-mail: home@avalonbg.com
	* @Owner: Avalon Ltd
	* @Version: 1.3.1
*}
{if $uni_minstojnost < $uni_price AND $uni_maxstojnost > $uni_price}
	<input type="hidden" id="uni_cart" value="{$uni_cart}" />
	<input type="hidden" id="uni_param_glp_3" value="{$uni_param_glp_3}" />
	<input type="hidden" id="uni_param_kimb_3" value="{$uni_param_kimb_3}" />
	<input type="hidden" id="uni_param_glp_4" value="{$uni_param_glp_4}" />
	<input type="hidden" id="uni_param_kimb_4" value="{$uni_param_kimb_4}" />
	<input type="hidden" id="uni_param_glp_5" value="{$uni_param_glp_5}" />
	<input type="hidden" id="uni_param_kimb_5" value="{$uni_param_kimb_5}" />
	<input type="hidden" id="uni_param_glp_6" value="{$uni_param_glp_6}" />
	<input type="hidden" id="uni_param_kimb_6" value="{$uni_param_kimb_6}" />
	<input type="hidden" id="uni_param_glp_9" value="{$uni_param_glp_9}" />
	<input type="hidden" id="uni_param_kimb_9" value="{$uni_param_kimb_9}" />
	<input type="hidden" id="uni_param_glp_10" value="{$uni_param_glp_10}" />
	<input type="hidden" id="uni_param_kimb_10" value="{$uni_param_kimb_10}" />
	<input type="hidden" id="uni_param_glp_12" value="{$uni_param_glp_12}" />
	<input type="hidden" id="uni_param_kimb_12" value="{$uni_param_kimb_12}" />
	<input type="hidden" id="uni_param_glp_18" value="{$uni_param_glp_18}" />
	<input type="hidden" id="uni_param_kimb_18" value="{$uni_param_kimb_18}" />
	<input type="hidden" id="uni_param_glp_24" value="{$uni_param_glp_24}" />
	<input type="hidden" id="uni_param_kimb_24" value="{$uni_param_kimb_24}" />
	<input type="hidden" id="uni_param_glp_30" value="{$uni_param_glp_30}" />
	<input type="hidden" id="uni_param_kimb_30" value="{$uni_param_kimb_30}" />
	<input type="hidden" id="uni_param_glp_36" value="{$uni_param_glp_36}" />
	<input type="hidden" id="uni_param_kimb_36" value="{$uni_param_kimb_36}" />
	<input type="hidden" id="uni_eur" value="{$uni_eur}" />
	<input type="hidden" id="uni_currency_code" value="{$uni_currency_code}" />
	<div id="uni-product-button-container" {if $unipayment_gap > 0}style="margin-top:{$unipayment_gap}px;"{/if}>
		{if $uni_zaglavie ne ''}
		<div class="uni_zaglavie">
			{$uni_zaglavie}
		</div>
		{/if}
		{if $uni_vnoska eq 'Yes'}
			<div id="btn_uni" class="uni_button">
				<div class="uni_button_body">
					<div class="uni_button_body_left">
						<div class="uni_button_txt1">{$uni_shema_current} ВНОСКИ</div>
						<div class="uni_button_line"></div>
						<div class="uni_button_txt2">{$uni_mesecna|number_format:2:".":""} {$uni_sign}{if $uni_mesecna_second != 0}<span style="font-size:80%;">({$uni_mesecna_second|number_format:2:".":""} {$uni_sign_second})</span>{/if}</div>
					</div>
					<div class="uni_button_body_right">
						<img src="{$uni_mini_logo}" style="width:100%;float:right;" />
					</div>
				</div>
			</div>
		{else}
			<div id="btn_uni" class="uni_button_without"></div>
		{/if}
	</div>
	<input type="hidden" name="product_id" id="product_id" value="{$uni_product_id}" />
	<div id="uni-product-popup-container" class="modalpayment_uni">
		<div class="{$modalpayment_content_uni}">
			<div id="uni_body" class="{$uni_body}">
				<div>
					<div class="uni_body">
						<a target="_blank" href="{$uni_reklama_url}"><img class="uni_image" title="Кредитен калкулатор UNI Credit {$uni_mod_version}" src="{$uni_picture}" alt="Кредитен калкулатор UNI Credit {$uni_mod_version}"></a>
						<div class="uni_body_txt">
							<div class="{$uni_gpr_container}">
								{if $uni_eur == 0}
									<div class="{$uni_title_head}">Само няколко клика до желаната покупка от 150 лева до 50 000 лева:</div>
								{elseif $uni_eur == 1}
									<div class="{$uni_title_head}">Само няколко клика до желаната покупка от 150 лева (75 евро) до 50 000 лева (25 000 евро):</div>
								{elseif $uni_eur == 2}
									<div class="{$uni_title_head}">Само няколко клика до желаната покупка от 75 евро (150 лева) до 25 000 евро (50 000 лева):</div>
								{elseif $uni_eur == 3}
									<div class="{$uni_title_head}">Само няколко клика до желаната покупка от 75 евро до 25 000 евро:</div>
								{/if}
								<div class="{$uni_title}">
									<p>1. Добавете желания от Вас продукт в кошницата.</p>
									<p>2. В меню <span>"Метод на плащане"</span> изберете <span>"На кредит с УниКредит Кънсюмър Файненсинг"</span>.</p>
									<p>3. Изберете <span>брой месечни вноски</span>, според <span>Вашите възможности и предпочитания</span>.</p>
									<p>4. Завършете кандидатстването <span>изцяло дигитално</span> или очаквайте телефонно обаждане.</p>
								</div>
								<div class="{$uni_calc_back}">
									<div class="uni_calc_logo"></div>
									<div class="{$uni_calc}">
										<div class="{$uni_gpr_container_row}">
											<div class="{$uni_gpr_column}">
												Цена на артикула
											</div>
											<div class="{$uni_gpr_column_right}">
												<input type="hidden" id="uni_price" value="{$uni_price}" />
												{assign var="uniPriceStr" value=$uni_price|number_format:2:".":""}
												{assign var=uniPriceArr value="."|explode:$uniPriceStr}
												{assign var="uniPriceSecondStr" value=$uni_price_second|number_format:2:".":""}
												{assign var=uniPriceSecondArr value="."|explode:$uniPriceSecondStr}
												{if $uni_eur == 0 || $uni_eur == 3}
													<span class="uni_red">
														<span id="uni_price_int">{$uniPriceArr[0]}</span>.
														<span class="uni_sub"><span id="uni_price_dec">{$uniPriceArr[1]}</span>&nbsp;{$uni_sign}</span>
													</span>
												{else}
													<span class="uni_red">
														<span id="uni_price_int">{$uniPriceArr[0]}</span>
														<span class="uni_sub">.<span id="uni_price_dec">{$uniPriceArr[1]}</span>&nbsp;{$uni_sign}</span> 
														<span style="font-size:70%;">
															(<span id="uni_price_second_int">{$uniPriceSecondArr[0]}</span>
															<span class="uni_sub">.<span id="uni_price_second_dec">{$uniPriceSecondArr[1]}</span>&nbsp;{$uni_sign_second}</span>)
														</span>
													</span>
												{/if}
											</div>
										</div>
										<div class="{$uni_gpr_container_row}">
											<div class="{$uni_gpr_column}">
												<span class="uni_red">{$uni_meseci_txt}</span>
											</div>
											<div class="{$uni_gpr_column_right}">
												<select id="uni_pogasitelni_vnoski_input" class="{$uni_txt_right}">
													{if $uni_meseci_3 and $uni_mesecna_3 ne 0}
													<option value="3" {if $uni_shema_current eq 3}selected{/if}>3 месеца</option>
													{/if}
													{if $uni_meseci_4 and $uni_mesecna_4 ne 0}
													<option value="4" {if $uni_shema_current eq 4}selected{/if}>4 месеца</option>
													{/if}
													{if $uni_meseci_5 and $uni_mesecna_5 ne 0}
													<option value="5" {if $uni_shema_current eq 5}selected{/if}>5 месеца</option>
													{/if}
													{if $uni_meseci_6 and $uni_mesecna_6 ne 0}
													<option value="6" {if $uni_shema_current eq 6}selected{/if}>6 месеца</option>
													{/if}
													{if $uni_meseci_9 and $uni_mesecna_9 ne 0}
													<option value="9" {if $uni_shema_current eq 9}selected{/if}>9 месеца</option>
													{/if}
													{if $uni_meseci_10 and $uni_mesecna_10 ne 0}
													<option value="10" {if $uni_shema_current eq 10}selected{/if}>10 месеца</option>
													{/if}
													{if $uni_meseci_12 and $uni_mesecna_12 ne 0}
													<option value="12" {if $uni_shema_current eq 12}selected{/if}>12 месеца</option>
													{/if}
													{if $uni_meseci_15 and $uni_mesecna_15 ne 0}
													<option value="15" {if $uni_shema_current eq 15}selected{/if}>15 месеца</option>
													{/if}
													{if $uni_meseci_18 and $uni_mesecna_18 ne 0}
													<option value="18" {if $uni_shema_current eq 18}selected{/if}>18 месеца</option>
													{/if}
													{if $uni_meseci_24 and $uni_mesecna_24 ne 0}
													<option value="24" {if $uni_shema_current eq 24}selected{/if}>24 месеца</option>
													{/if}
													{if $uni_meseci_30 and $uni_mesecna_30 ne 0}
													<option value="30" {if $uni_shema_current eq 30}selected{/if}>30 месеца</option>
													{/if}
													{if $uni_meseci_36 and $uni_mesecna_36 ne 0}
													<option value="36" {if $uni_shema_current eq 36}selected{/if}>36 месеца</option>
													{/if}
												</select>
											</div>
										</div>
										<div class="{$uni_gpr_container_row}">
											<div class="{$uni_gpr_column}">
												{$uni_vnoska_txt}
											</div>
											<div class="{$uni_gpr_column_right}">
												{if $uni_eur == 0 or $uni_eur == 3}
												  <span class="uni_red">
													<span id="uni_vnoska_int"></span>
													<span class="uni_sub">.<span id="uni_vnoska_dec"></span>&nbsp;{$uni_sign}</span>
												  </span>
												{else}
												  <span class="uni_red">
													<span id="uni_vnoska_int"></span>
													<span class="uni_sub">.<span id="uni_vnoska_dec"></span>&nbsp;{$uni_sign}</span> 
													<span style="font-size:70%;">
													  (<span id="uni_vnoska_second_int"></span>
													  <span class="uni_sub">.<span id="uni_vnoska_second_dec"></span>&nbsp;{$uni_sign_second}</span>)
													</span>
												  </span>
												{/if}
											</div>
										</div>
										<div class="{$uni_gpr_container_row}">
											<div class="{$uni_gpr_column}">
												ГЛП
											</div>
											<div class="{$uni_gpr_column_right}">
												<span class="uni_red"><span id="uni_glp_int"></span>%</span>
											</div>
										</div>
										<div class="{$uni_gpr_container_row}">
											<div class="{$uni_gpr_column}">
												ГПР
											</div>
											<div class="{$uni_gpr_column_right}">
												<span class="uni_red"><span id="uni_gpr_int"></span>%</span>
											</div>
										</div>
										<div class="{$uni_gpr_container_row}">
											<div class="{$uni_panel_help_text}">* Срокът на изплащане се заявява при приключване на поръчката.</div>
										</div>
									</div>
								</div>
							</div>
							<div style="padding-bottom:20px;"></div>
							<div class="uni_buttons">
								<div class="{$uni_btn_seccondary}" id="uni_back_unicredit">
									<div class="{$uni_btn_seccondary_inner}">
										<div class="uni_btn_seccondary_inner_text">Откажи</div>
									</div>
								</div>
								<div class="{$uni_btn_primary}" id="uni_buy_unicredit">
									<div class="{$notify_badge}"></div>
									<div class="{$uni_btn_primary_inner}">
										<div class="uni_btn_primary_inner_text">Добавете в количката</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--  Show panel -->
	<script type="application/javascript">
	let uni_old_vnoski;
	
	function uniChangeContainer(){
		var uni_label_container = document.getElementsByClassName("uni-label-container")[0];
		if (uni_label_container.style.visibility == 'visible'){
			uni_label_container.style.visibility = 'hidden';
			uni_label_container.style.opacity = 0;
			uni_label_container.style.transition = 'visibility 0s, opacity 0.5s ease';
		}else{
			uni_label_container.style.visibility = 'visible';
			uni_label_container.style.opacity = 1;
		}
	}

	const uniConvertToDotDecimal = (price) => {
		price = price.trim();
		if (price.endsWith(".") || price.endsWith(",")) {
			price = price.slice(0, -1);
		}
		if (price.includes('.') && price.includes(',')) {
			if (price.lastIndexOf(',') < price.lastIndexOf('.')) {
				price = price.replace(/,/g, '');
			} else {
				price = price.replace(/\./g, '').replace(/,/g, '.');
			}
		} else if (price.includes(',')) {
			if (price.split(',').length - 1 === 1) {
				price = price.replace(/,/g, '.');
			} else {
				price = price.replace(/,/g, '');
			}
		}
		return price;
	}

	jQuery(document).ready(function($) {
		const uni_price = document.getElementById('uni_price');
		if (uni_price != null) {
			$("#uni-product-popup-container").prependTo("body");
			
			const uni_pogasitelni_vnoski_input = document.getElementById("uni_pogasitelni_vnoski_input");
			const btn_uni = document.getElementById("btn_uni");
			const uni_back_unicredit = document.getElementById("uni_back_unicredit");
			const uni_buy_unicredit = document.getElementById("uni_buy_unicredit");
			let uni_price1 = uni_price.value;
			let uni_quantity = 1;
			let uni_priceall = parseFloat(uni_price1) * uni_quantity;
			
			if (uni_pogasitelni_vnoski_input !== null && btn_uni !== null) {
				
				function uni_pogasitelni_vnoski_input_change() {
					const uni_vnoski = parseFloat(document.getElementById("uni_pogasitelni_vnoski_input").value);
					const uni_price = parseFloat(document.getElementById('uni_price').value);
					const uni_param_kimb_3 = parseFloat(document.getElementById("uni_param_kimb_3").value);
					const uni_param_kimb_4 = parseFloat(document.getElementById("uni_param_kimb_4").value);
					const uni_param_kimb_5 = parseFloat(document.getElementById("uni_param_kimb_5").value);
					const uni_param_kimb_6 = parseFloat(document.getElementById("uni_param_kimb_6").value);
					const uni_param_kimb_9 = parseFloat(document.getElementById("uni_param_kimb_9").value);
					const uni_param_kimb_10 = parseFloat(document.getElementById("uni_param_kimb_10").value);
					const uni_param_kimb_12 = parseFloat(document.getElementById("uni_param_kimb_12").value);
					const uni_param_kimb_18 = parseFloat(document.getElementById("uni_param_kimb_18").value);
					const uni_param_kimb_24 = parseFloat(document.getElementById("uni_param_kimb_24").value);
					const uni_param_kimb_30 = parseFloat(document.getElementById("uni_param_kimb_30").value);
					const uni_param_kimb_36 = parseFloat(document.getElementById("uni_param_kimb_36").value);
					
					$.ajax({
						url : "{$uni_get_product_link}",
						type : 'POST',
						dataType: 'json',
						data : {
							uni_vnoski: uni_vnoski,
							uni_price: uni_price,
							uni_param_kimb_3: uni_param_kimb_3,
							uni_param_kimb_4: uni_param_kimb_4,
							uni_param_kimb_5: uni_param_kimb_5,
							uni_param_kimb_6: uni_param_kimb_6,
							uni_param_kimb_9: uni_param_kimb_9,
							uni_param_kimb_10: uni_param_kimb_10,
							uni_param_kimb_12: uni_param_kimb_12,
							uni_param_kimb_18: uni_param_kimb_18,
							uni_param_kimb_24: uni_param_kimb_24,
							uni_param_kimb_30: uni_param_kimb_30,
							uni_param_kimb_36: uni_param_kimb_36
						},
						success : function( json ) {
							if (json.success == 'success') {
								const uni_eur = parseInt(document.getElementById("uni_eur").value);
								let uni_mesecna = 0;
								let uni_glp = 0;
								let uni_gpr = 0;
								switch (uni_vnoski) {
									case 3:
										uni_mesecna = parseFloat(json.uni_mesecna_3);
										uni_gpr = parseFloat(json.uni_gpr_3);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_3").value);
									break;
									case 4:
										uni_mesecna = parseFloat(json.uni_mesecna_4);
										uni_gpr = parseFloat(json.uni_gpr_4);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_4").value);
									break;
									case 5:
										uni_mesecna = parseFloat(json.uni_mesecna_5);
										uni_gpr = parseFloat(json.uni_gpr_5);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_5").value);
									break;
									case 6:
										uni_mesecna = parseFloat(json.uni_mesecna_6);
										uni_gpr = parseFloat(json.uni_gpr_6);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_6").value);
									break;
									case 9:
										uni_mesecna = parseFloat(json.uni_mesecna_9);
										uni_gpr = parseFloat(json.uni_gpr_9);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_9").value);
									break;
									case 10:
										uni_mesecna = parseFloat(json.uni_mesecna_10);
										uni_gpr = parseFloat(json.uni_gpr_10);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_10").value);
									break;
									case 12:
										uni_mesecna = parseFloat(json.uni_mesecna_12);
										uni_gpr = parseFloat(json.uni_gpr_12);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_12").value);
									break;
									case 18:
										uni_mesecna = parseFloat(json.uni_mesecna_18);
										uni_gpr = parseFloat(json.uni_gpr_18);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_18").value);
									break;
									case 24:
										uni_mesecna = parseFloat(json.uni_mesecna_24);
										uni_gpr = parseFloat(json.uni_gpr_24);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_24").value);
									break;
									case 30:
										uni_mesecna = parseFloat(json.uni_mesecna_30);
										uni_gpr = parseFloat(json.uni_gpr_30);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_30").value);
									break;
									case 36:
										uni_mesecna = parseFloat(json.uni_mesecna_36);
										uni_gpr = parseFloat(json.uni_gpr_36);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_36").value);
									break;
									default:
										uni_mesecna = parseFloat(json.uni_mesecna_3);
										uni_gpr = parseFloat(json.uni_gpr_3);
										uni_glp = parseFloat(document.getElementById("uni_param_glp_3").value);
								}
								const uni_vnoska_int = document.getElementById("uni_vnoska_int");
								const uni_vnoska_dec = document.getElementById("uni_vnoska_dec");
								const uni_vnoska_second_int = document.getElementById("uni_vnoska_second_int");
								const uni_vnoska_second_dec = document.getElementById("uni_vnoska_second_dec");
								const uni_glp_int = document.getElementById("uni_glp_int");
								const uni_gpr_int = document.getElementById("uni_gpr_int");
								const uni_vnoska_arr = uni_mesecna.toFixed(2).split(".");
								uni_vnoska_int.textContent = uni_vnoska_arr[0];
								uni_vnoska_dec.textContent = uni_vnoska_arr[1];
								if (uni_vnoska_second_int !== null && uni_vnoska_second_dec !== null) {
									if (uni_eur == 1){
										const uni_vnoska_second_arr = (uni_mesecna / 1.95583).toFixed(2).split(".");
										uni_vnoska_second_int.textContent = uni_vnoska_second_arr[0];
										uni_vnoska_second_dec.textContent = uni_vnoska_second_arr[1];
									}
									if (uni_eur == 2){
										const uni_vnoska_second_arr = (uni_mesecna * 1.95583).toFixed(2).split(".");
										uni_vnoska_second_int.textContent = uni_vnoska_second_arr[0];
										uni_vnoska_second_dec.textContent = uni_vnoska_second_arr[1];
									}
								}
								uni_glp_int.textContent = uni_glp.toFixed(2);
								uni_gpr_int.textContent = uni_gpr.toFixed(2);
							}
						}
					});
				}
				
				uni_pogasitelni_vnoski_input.addEventListener('change', event => {
					uni_pogasitelni_vnoski_input_change();
				});
				
				uni_pogasitelni_vnoski_input.addEventListener('focus', event => {
					uni_old_vnoski = $(this).val();
				});
				
				$("#btn_uni").click(function() {
					{if $uni_cart eq 1}
					$("button[type='submit'][name='Submit']").first().trigger( "click" );
					{else}
					let uni_price1 = document.getElementById("our_price_display").innerHTML.replace(/[^\d.,-]/g, '');
					uni_price1 = uniConvertToDotDecimal(uni_price1);
					if (document.getElementsByName("qty") !== null){
						uni_quantity = parseFloat(document.getElementsByName("qty")[0].value);
					}
					uni_priceall = parseFloat(uni_price1) * uni_quantity;
					
					const uni_eur = parseInt(document.getElementById("uni_eur").value);
					const uni_currency_code = document.getElementById("uni_currency_code").value;
					switch (uni_eur) {
						case 0:
							break;
						case 1:
							if (uni_currency_code == "EUR") {
								uni_priceall = uni_priceall * 1.95583;
							}
							break;
						case 2:
						case 3:
							if (uni_currency_code == "BGN") {
								uni_priceall = uni_priceall / 1.95583;
							}
							break;
					}
					
					const uni_price = document.getElementById('uni_price');
					uni_price.value = uni_priceall;
					
					const uni_price_int = document.getElementById('uni_price_int');
					uni_price_int.innerHTML = Math.floor(uni_priceall);
					const uni_price_dec = document.getElementById('uni_price_dec');
					const decimalPartTwoDigitsStr = String(Math.ceil((uni_priceall - Math.trunc(uni_priceall)) * 100)).padStart(2, '0');
					uni_price_dec.innerHTML = decimalPartTwoDigitsStr;
					
					const uni_price_second_int = document.getElementById("uni_price_second_int");
					const uni_price_second_dec = document.getElementById("uni_price_second_dec");
					if (uni_price_second_int !== null && uni_price_second_dec !== null) {
						if (uni_eur == 1) {
							const uni_price_second_arr = (uni_priceall / 1.95583).toFixed(2).split(".");
							uni_price_second_int.textContent = uni_price_second_arr[0];
							uni_price_second_dec.textContent = uni_price_second_arr[1];
						}
						if (uni_eur == 2) {
							const uni_price_second_arr = (uni_priceall * 1.95583).toFixed(2).split(".");
							uni_price_second_int.textContent = uni_price_second_arr[0];
							uni_price_second_dec.textContent = uni_price_second_arr[1];
						}
					}
					
					uni_pogasitelni_vnoski_input_change();
					$( "#uni-product-popup-container" ).show("slow");
					{/if}
				});
				
				$("#uni_back_unicredit").click(function() {
					$( "#uni-product-popup-container" ).hide("slow");
				});
				
				$("#uni_buy_unicredit").click(function(e) {
					e.preventDefault();
					$("#uni-product-popup-container").hide();
					$("button[type='submit'][name='Submit']").first().trigger( "click" );
				});
			}
		}
	});
	</script>
{/if}
