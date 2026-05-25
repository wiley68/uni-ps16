<?php
	/**
		* @File: unipayment.php
		* @Author: Ilko Ivanov
		* @Author e-mail: ilko.iv@gmail.com
		* @Publisher: Avalon Ltd
		* @Publisher e-mail: home@avalonbg.com
		* @Owner: Avalon Ltd
		* @Version: 1.4.1
	*/
	if (!defined('_PS_VERSION_'))
	exit;
	if (!defined('UNI_FINANCIAL_PRECISION')) define('UNI_FINANCIAL_PRECISION', 1.0e-08);
	if (!defined('UNI_FINANCIAL_MAX_ITERATIONS')) define('UNI_FINANCIAL_MAX_ITERATIONS', 128);

	class UniPayment extends PaymentModule {
		public $uni_liveurl = "https://unicreditconsumerfinancing.info";

		public function __construct() {
			$this->name = 'unipayment';
			$this->tab = 'payments_gateways';
			$this->version = '1.4.1';
			$this->author = 'Ilko Ivanov';
			$this->ps_versions_compliancy = array('min' => '1.6', 'max' => '1.6.999.999');
			$this->bootstrap = true;
			parent::__construct();
			$this->displayName = $this->l('УНИ Кредит покупки на Кредит');
			$this->description = $this->l('Дава възможност на Вашите клиенти да закупуват стока на изплащане с УНИ Кредит');
			$this->confirmUninstall = $this->l('Сигурни ли сте, че желаете да го деинсталирате?');
			if (!Configuration::get('UNIPAYMENT_NAME'))
			$this->warning = $this->l('No name provided');
		}

		public function install() {
			if (Shop::isFeatureActive())
			Shop::setContext(Shop::CONTEXT_ALL);
			if (!(Configuration::get('PS_OS_UNIPAYMENT') > 0)){
				$unipayment_OrderState = new OrderState();
				$unipayment_OrderState->name = array_fill(0,10,"УНИ Кредит покупки на Кредит");
				$unipayment_OrderState->send_mail = 0;
				$unipayment_OrderState->template = "";
				$unipayment_OrderState->invoice = 0;
				$unipayment_OrderState->color = "#DDEAF8";
				$unipayment_OrderState->unremovable = false;
				$unipayment_OrderState->logable = 0;
				$unipayment_OrderState->add();
				Configuration::updateValue('PS_OS_UNIPAYMENT',$unipayment_OrderState->id);
			}
			return parent::install() &&
			$this->registerHook('displayRightColumnProduct') &&
			$this->registerHook('payment')&&
			$this->registerHook('displayPaymentEU')&&
			$this->registerHook('displayReassurance')&&
			$this->registerHook('displayHome')&&
			$this->registerHook('paymentReturn')&&
			Configuration::updateValue('UNIPAYMENT_NAME', 'uni credit payment');
		}

		public function uninstall() {
			if (!parent::uninstall() ||
				!Configuration::deleteByName('UNIPAYMENT_NAME') ||
				!Configuration::deleteByName('PS_OS_UNIPAYMENT') ||
				!Configuration::deleteByName('unipayment_status') ||
				!Configuration::deleteByName('unipayment_unicid') ||
				!Configuration::deleteByName('unipayment_reklama') ||
				!Configuration::deleteByName('unipayment_cart') ||
				!Configuration::deleteByName('unipayment_debug') ||
				!Configuration::deleteByName('unipayment_gap')
			)
				return false;
			return true;
		}

		public function getContent() {
			$output = null;
			if (Tools::isSubmit('submit'.$this->name))
			{
				$unipayment_status = intval(Tools::getValue('unipayment_status'));
				$unipayment_unicid = strval(Tools::getValue('unipayment_unicid'));
				$unipayment_reklama = intval(Tools::getValue('unipayment_reklama'));
				$unipayment_cart = intval(Tools::getValue('unipayment_cart'));
				$unipayment_debug = intval(Tools::getValue('unipayment_debug'));
				$unipayment_gap = strval(Tools::getValue('unipayment_gap'));
				
				Configuration::updateValue('unipayment_status', $unipayment_status);
				Configuration::updateValue('unipayment_unicid', $unipayment_unicid);
				Configuration::updateValue('unipayment_reklama', $unipayment_reklama);
				Configuration::updateValue('unipayment_cart', $unipayment_cart);
				Configuration::updateValue('unipayment_debug', $unipayment_debug);
				Configuration::updateValue('unipayment_gap', $unipayment_gap);
				
				$output .= $this->displayConfirmation ($this->l('The changes have been successfully saved'));
			}
			return $output.$this->displayForm();
		}

		public function displayForm() {
			$default_lang = (int)Configuration::get('PS_LANG_DEFAULT');

			$fields_form[0]['form'] = array(
				'legend' => array(
					'title' => 'Настройки',
				),
				'input' => array(
					array(
						'type'      => 'radio',
						'label'     => 'UNI Credit покупки на Кредит',
						'desc'      => 'Дава възможност на Вашите клиенти да закупуват стока на изплащане с UNI Credit',
						'name'      => 'unipayment_status',
						'required'  => true,
						'class'     => 't',
						'is_bool'   => true,
						'values'    => array(
							array(
								'id'    => 'active_on',
								'value' => 1,
								'label' => 'Разреши'
							),
							array(
								'id'    => 'active_off',
								'value' => 0,
								'label' => 'Забрани'
							)
						),
					),
					array(
						'type'      => 'text',
						'label'     => $this->l('Уникален идентификационен код на магазина Ви.'),
						'desc'      => $this->l('Уникален идентификационен код на магазина Ви в системата на УНИ Кредит.'),
						'name'      => 'unipayment_unicid',
						'size'  => 36,
						'required'  => true
					),
					array(
						'type'      => 'radio',
						'label'     => 'Визуализиране на реклама',
						'desc'      => 'Можете да включвате или изключвате показването на реклама в началната страница на магазина',
						'name'      => 'unipayment_reklama',
						'required'  => true,
						'class'     => 't',
						'is_bool'   => true,
						'values'    => array(
							array(
								'id'    => 'active_rek_on',
								'value' => 1,
								'label' => 'Разреши'
							),
							array(
								'id'    => 'active_rek_off',
								'value' => 0,
								'label' => 'Забрани'
							)
						),
					),
					array(
						'type'      => 'radio',
						'label'     => 'Директно добавяне на продукта в кошницата',
						'desc'      => 'Ако изберете тази опция, при натискане на бутона на калкулатора в продуктовата страница, избрания продукт директно ще се добавя в кошницата',
						'name'      => 'unipayment_cart',
						'required'  => true,
						'class'     => 't',
						'is_bool'   => true,
						'values'    => array(
							array(
								'id'    => 'active_cart_on',
								'value' => 1,
								'label' => 'Разреши'
							),
							array(
								'id'    => 'active_cart_off',
								'value' => 0,
								'label' => 'Забрани'
							)
						),
					),
					array(
						'type'      => 'radio',
						'label'     => 'Режим отстраняване на грешки',
						'desc'      => 'Моля изберете тази опция ако искате да включите режима за отстраняване на грешки',
						'name'      => 'unipayment_debug',
						'required'  => true,
						'class'     => 't',
						'is_bool'   => true,
						'values'    => array(
							array(
								'id'    => 'uni_debug_on',
								'value' => 1,
								'label' => 'Разреши'
							),
							array(
								'id'    => 'uni_debug_off',
								'value' => 0,
								'label' => 'Забрани'
							)
						),
					),
					array(
						'type'      => 'text',
						'label'     => 'Свободно място над бутона',
						'desc'      => 'Свободно място над бутона в px.',
						'name'      => 'unipayment_gap',
						'size'  => 100,
						'required'  => true
					),
				),
				'submit' => array(
					'title' => $this->l('Запиши'),
					'class' => 'button'
				)
			);

			$helper = new HelperForm();

			$helper->module = $this;
			$helper->name_controller = $this->name;
			$helper->token = Tools::getAdminTokenLite('AdminModules');
			$helper->currentIndex = AdminController::$currentIndex.'&configure='.$this->name;

			$helper->default_form_language = $default_lang;
			$helper->allow_employee_form_lang = $default_lang;

			$helper->title = $this->displayName;
			$helper->show_toolbar = true;
			$helper->toolbar_scroll = true;
			$helper->submit_action = 'submit'.$this->name;
			$helper->toolbar_btn = array(
				'save' =>
				array(
					'desc' => $this->l('Save'),
					'href' => AdminController::$currentIndex.'&configure='.$this->name.'&save'.$this->name.
					'&token='.Tools::getAdminTokenLite('AdminModules'),
				),
				'back' => array(
					'href' => AdminController::$currentIndex.'&token='.Tools::getAdminTokenLite('AdminModules'),
					'desc' => $this->l('Back to list')
				)
			);

			$helper->fields_value['unipayment_status'] = Configuration::get('unipayment_status');
			$helper->fields_value['unipayment_unicid'] = Configuration::get('unipayment_unicid');
			$helper->fields_value['unipayment_reklama'] = Configuration::get('unipayment_reklama');
			$helper->fields_value['unipayment_cart'] = Configuration::get('unipayment_cart');
			$helper->fields_value['unipayment_debug'] = Configuration::get('unipayment_debug');
			$helper->fields_value['unipayment_gap'] = Configuration::get('unipayment_gap') == "" ? 0 : Configuration::get('unipayment_gap');

			$htmljs = '<script type="text/javascript" src="../modules/unipayment/js/unipaymentadmin.js"></script>';
			$link_to_getmappings_uni = $this->context->link->getModuleLink('unipayment', 'createkop', array());
			$link_to_refresh_cache_uni = $this->context->link->getModuleLink('unipayment', 'refreshcache', array());

			$add_options = '<input type="hidden" id="link_to_getmappings_uni" value="' . $link_to_getmappings_uni . '" >';
			$add_options .= '<input type="hidden" id="link_to_refresh_cache_uni" value="' . $link_to_refresh_cache_uni . '" >';

			$add_options .= '<div class="panel">';
			$add_options .= '<div class="panel-heading">Съответствие между Категории и КОП на SmartUCF UNI Credit системата</div>';
			$add_options .= '<div class="form-wrapper">';

			$uni_categories = $this->getKopData(false);

			$add_options .= '<div class="form-group row">';
			$add_options .= '<div class="col-sm-1">№ категория</div>';
			$add_options .= '<div class="col-sm-5">Име на категория</div>';
			$add_options .= '<div class="col-sm-3">Стандартен КОП</div>';
			$add_options .= '<div class="col-sm-3">Промо КОП</div>';
			$add_options .= '</div>';

			foreach ($uni_categories as $category) {
				$add_options .= '<div class="form-group row">';
				$add_options .= '<div class="col-sm-1" name="uni_category_id">';
				$add_options .= $category['category_id'] . '</div>';
				$add_options .= '<div class="col-sm-5">';
				$add_options .= $category['name'] . '</div>';
				$add_options .= '<div class="col-sm-3">';
				$add_options .= '<input type="text" name="uni_category_kop" value="' . $category['kop'] . '"></div>';
				$add_options .= '<div class="col-sm-3">';
				$add_options .= '<input type="text" name="uni_category_promo" value="' . $category['promo'] . '"></div>';
				$add_options .= '</div>';
				$add_options .= '<input type="hidden" name="uni_category_kimb" value="' . $category['kimb'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_time" value="' . $category['kimb_time'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_3" value="' . $category['stats']['kimb_3'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_3" value="' . $category['stats']['glp_3'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_4" value="' . $category['stats']['kimb_4'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_4" value="' . $category['stats']['glp_4'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_5" value="' . $category['stats']['kimb_5'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_5" value="' . $category['stats']['glp_5'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_6" value="' . $category['stats']['kimb_6'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_6" value="' . $category['stats']['glp_6'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_9" value="' . $category['stats']['kimb_9'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_9" value="' . $category['stats']['glp_9'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_10" value="' . $category['stats']['kimb_10'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_10" value="' . $category['stats']['glp_10'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_12" value="' . $category['stats']['kimb_12'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_12" value="' . $category['stats']['glp_12'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_15" value="' . $category['stats']['kimb_15'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_15" value="' . $category['stats']['glp_15'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_18" value="' . $category['stats']['kimb_18'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_18" value="' . $category['stats']['glp_18'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_24" value="' . $category['stats']['kimb_24'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_24" value="' . $category['stats']['glp_24'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_30" value="' . $category['stats']['kimb_30'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_30" value="' . $category['stats']['glp_30'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_kimb_36" value="' . $category['stats']['kimb_36'] . '">';
				$add_options .= '<input type="hidden" name="uni_category_glp_36" value="' . $category['stats']['glp_36'] . '">';
			}

			$add_options .= '</div>';
			$add_options .= '<div class="panel-footer"><button type="button" class="button" onclick="create_uni_kop();"><i class="process-icon-save"></i> Запиши промените в таблицата на съответствия на КОП</button>&nbsp;<button type="button" class="button" onclick="refresh_uni_cache();"><i class="process-icon-refresh"></i> Ръчно обнови кеша на параметрите</button></div>';
			$add_options .= '</div>';

			return $helper->generateForm($fields_form) . $add_options . $htmljs;
		}

		public function getAllCategories($parentId) {
			$retVal = array(
				$parentId
			);
			$root_category = new Category($parentId, $this->context->language->id);
			$sub_categories = $root_category->getSubCategories($this->context->language->id);
			foreach ($sub_categories as $category) {
				$retVal = array_merge($retVal, $this->getAllCategories($category['id_category']));
			}
			return $retVal;
		}

		public function checkCurrency($cart) {
			$currency_order = new Currency($cart->id_currency);
			$currencies_module = $this->getCurrency($cart->id_currency);
			if (is_array($currencies_module))
			foreach ($currencies_module as $currency_module)
			if ($currency_order->id == $currency_module['id_currency'])
			return true;
			return false;
		}

		public function hookDisplayHome($params) {

			$this->context->controller->addCSS($this->_path.'css/unipanel.css');

			$uni_status = (int)Configuration::get('unipayment_status');
			$uni_reklama = (int)Configuration::get('unipayment_reklama');
			if ($uni_status == 1 && $uni_reklama == 1) {
				$uni_unicid = (string)Configuration::get('unipayment_unicid');
				$uni_logo = '';
				$uni_backurl = '';
				$uni_picture = '';
				$uni_container_txt1 = '';
				$uni_container_txt2 = '';
				$uni_container_status = 'No';

				$paramsuni = $this->getCachedUniParams($uni_unicid);

				$useragent = array_key_exists('HTTP_USER_AGENT', $_SERVER) ? $_SERVER['HTTP_USER_AGENT'] : '';
				if(preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4))){
					$deviceis = "mobile";
				}else{
					$deviceis = "pc";
				}

				$uni_logo = _PS_BASE_URL_ . "/modules/unipayment/css/uni_logo.jpg";
				$uni_backurl = $paramsuni['uni_backurl'];
				$uni_picture = _PS_BASE_URL_ . "/modules/unipayment/css/unim.png";
				$uni_container_txt1 = $paramsuni['uni_container_txt1'];
				$uni_container_txt2 = $paramsuni['uni_container_txt2'];
				$uni_container_status = $paramsuni['uni_container_status'];
				$uni_status_cp = $paramsuni['uni_status'];

				$this->context->smarty->assign(
					array(
						'deviceis' => $deviceis,
						'uni_container_status' => $uni_container_status,
						'uni_logo' => $uni_logo,
						'uni_backurl' => $uni_backurl,
						'uni_picture' => $uni_picture,
						'uni_container_txt1' => $uni_container_txt1,
						'uni_container_txt2' => $uni_container_txt2,
						'uni_status_cp' => $uni_status_cp
					)
				);

				return $this->display(__FILE__, 'unipanel.tpl');
			}else{
				return null;
			}
		}

		public function hookPayment($params) {
			if (!$this->active)
				return null;
			if (!$this->checkCurrency($params['cart']))
				return null;

			$uni_status = (int)Configuration::get('unipayment_status');
			$uni_currency_code = $this->context->currency->iso_code;
			if ($uni_status == 0 || ($uni_currency_code != 'EUR' && $uni_currency_code != 'BGN'))
				return null;

			$uni_unicid = (string)Configuration::get('unipayment_unicid');
			$uni_ch = curl_init();
			curl_setopt($uni_ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($uni_ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($uni_ch, CURLOPT_MAXREDIRS, 3);
			curl_setopt($uni_ch, CURLOPT_TIMEOUT, 6);
			curl_setopt($uni_ch, CURLOPT_URL, $this->uni_liveurl . '/function/getparameters.php?cid=' . $uni_unicid);

			$response = curl_exec($uni_ch);
			$httpCode = curl_getinfo($uni_ch, CURLINFO_HTTP_CODE);
			curl_close($uni_ch);
			if ($response === false || $httpCode !== 200) {
				return null;
			}
			$paramsuni = json_decode($response, true);
			if ($paramsuni === null) {
				return null;
			}

			$cart = $this->context->cart;
			$uni_price = $cart->getOrderTotal(true, Cart::ONLY_PRODUCTS);
			$uni_minstojnost = floatval($paramsuni['uni_minstojnost']);
			$uni_maxstojnost = floatval($paramsuni['uni_maxstojnost']);

			if (empty($paramsuni) || $paramsuni['uni_status'] != "Yes")
				return null;

			if ($uni_price < $uni_minstojnost || $uni_price > $uni_maxstojnost)
				return null;

			$this->context->controller->addCSS($this->_path.'css/unipayment.css');

			$this->smarty->assign(array(
				'unithis_path' => $this->_path,
				'unithis_path_bw' => $this->_path,
				'unithis_path_ssl' => Tools::getShopDomainSsl(true, true).__PS_BASE_URI__.'modules/'.$this->name.'/'
			));
			return $this->display(__FILE__, 'payment.tpl');
		}

		public function hookDisplayPaymentEU($params) {
			if (!$this->active)
			return;
			if (!$this->checkCurrency($params['cart']))
			return;
			$payment_options = array(
				'cta_text' => $this->l('Pay by UNI Credit'),
				'action' => $this->context->link->getModuleLink($this->name, 'validation', array(), true)
			);
			return $payment_options;
		}

		public function hookDisplayRightColumnProduct($params) {
			if ($this->context->controller instanceof ProductController) {

				$uni_status = (int)Configuration::get('unipayment_status');
				$uni_currency_code = $this->context->currency->iso_code;
				$unipayment_gap = (int)Configuration::get('unipayment_gap');

				if ($uni_status > 0 && ($uni_currency_code == 'EUR' || $uni_currency_code == 'BGN')) {

					$uni_cart = (int)Configuration::get('unipayment_cart');
					$this->context->controller->addCSS($this->_path.'css/unipayment.css');
					$unipayment_unicid = '';
					$uni_minstojnost = 150;
					$uni_price = 0;
					$uni_maxstojnost = 20000;
					$uni_zaglavie = '';
					$uni_btn_theme = '';
					$uni_button_position = 2;
					$uni_vnoska = 'No';
					$uni_mesecna = 0.00;
					$uni_btn_theme_border = '';
					$uni_background_button = '';
					$uni_btn_theme_background = '';
					$uni_reklama_url = '';
					$uni_mod_version = '';
					$uni_picture = '';
					$uni_mesecna_3 = 0.00;
					$uni_param_glp_3 = 0.00;
					$uni_gpr_3 = 0.00;
					$uni_mesecna_4 = 0.00;
					$uni_param_glp_4 = 0.00;
					$uni_gpr_4 = 0.00;
					$uni_mesecna_5 = 0.00;
					$uni_param_glp_5 = 0.00;
					$uni_gpr_5 = 0.00;
					$uni_mesecna_6 = 0.00;
					$uni_param_glp_6 = 0.00;
					$uni_gpr_6 = 0.00;
					$uni_mesecna_9 = 0.00;
					$uni_param_glp_9 = 0.00;
					$uni_gpr_9 = 0.00;
					$uni_mesecna_10 = 0.00;
					$uni_param_glp_10 = 0.00;
					$uni_gpr_10 = 0.00;
					$uni_mesecna_12 = 0.00;
					$uni_param_glp_12 = 0.00;
					$uni_gpr_12 = 0.00;
					$uni_mesecna_15 = 0.00;
					$uni_param_glp_15 = 0.00;
					$uni_gpr_15 = 0.00;
					$uni_mesecna_18 = 0.00;
					$uni_param_glp_18 = 0.00;
					$uni_gpr_18 = 0.00;
					$uni_mesecna_24 = 0.00;
					$uni_param_glp_24 = 0.00;
					$uni_gpr_24 = 0.00;
					$uni_mesecna_30 = 0.00;
					$uni_param_glp_30 = 0.00;
					$uni_gpr_30 = 0.00;
					$uni_mesecna_36 = 0.00;
					$uni_param_glp_36 = 0.00;
					$uni_gpr_36 = 0.00;

					$uni_unicid = (string)Configuration::get('unipayment_unicid');
					$product_id = (int)Tools::getValue('id_product');
					$uni_price = (float)Product::getPriceStatic($product_id, true);
					$uni_mod_version = $this->version;

					$paramsuni = $this->getCachedUniParams($uni_unicid);

					if (empty($paramsuni) || $paramsuni['uni_status'] != "Yes") {
						return null;
					}

					$uni_eur = (int)$paramsuni['uni_eur'];
					$uni_sign_second = $uni_eur == 2 || $uni_eur == 3 ? 'лева' : 'евро';

					$useragent = array_key_exists('HTTP_USER_AGENT', $_SERVER) ? $_SERVER['HTTP_USER_AGENT'] : '';
					if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i', $useragent ) || preg_match ( '/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4))) {
						$deviceis = "mobile";
					} else {
						$deviceis = "pc";
					}

					if (intval($paramsuni['uni_testenv']) == 1) {
						$uni_service = $paramsuni['uni_test_service'];
					} else {
						$uni_service = $paramsuni['uni_production_service'];
					}
					$uni_user = htmlspecialchars_decode($paramsuni['uni_user']);
					$uni_password = htmlspecialchars_decode($paramsuni['uni_password']);

					$uni_shema_current = intval($paramsuni['uni_shema_current']);

					$prod_categories = Product::getProductCategories(intval($product_id));
					$uni_product_cat_id = intval($prod_categories[sizeof($prod_categories) - 1]);

					if (file_exists(_PS_MODULE_DIR_ . 'unipayment/keys/kop.json')) {
						$kopdata = file_get_contents(_PS_MODULE_DIR_ . 'unipayment/keys/kop.json');
						$uni_categories_kop = json_decode($kopdata, true);
						$uni_key = array_search($uni_product_cat_id, array_column($uni_categories_kop, 'category_id'));
						$uni_promo_data = $paramsuni['uni_promo_data'];
						$curr_date = date("Y-m-d H:i");
						$date_to = date("Y-m-d H:i", strtotime($uni_promo_data));
						if ($curr_date <= $date_to){
							$udata = true;
						}else{
							$udata = false;
						}

						$uni_promo = $paramsuni['uni_promo'];
						$uni_promo_meseci_znak = $paramsuni['uni_promo_meseci_znak'];
						$uni_promo_meseci = $paramsuni['uni_promo_meseci'];
						$uni_promo_price = $paramsuni['uni_promo_price'];
						if (($uni_promo == "Yes") && ($udata)){
							if ($uni_promo_meseci_znak == "eq"){
								$uni_promo_meseci_arr = explode(",", $uni_promo_meseci);
								if (($uni_price >= floatval($uni_promo_price)) && is_array($uni_promo_meseci_arr) && in_array($uni_shema_current, $uni_promo_meseci_arr)){
									$uni_kop = $uni_categories_kop[$uni_key]['promo'];
									if (empty($uni_categories_kop[$uni_key]['promo'])){
										$uni_kop = $uni_categories_kop[$uni_key]['kop'];
									}
								}else{
									$uni_kop = $uni_categories_kop[$uni_key]['kop'];
								}
							}else{
								$uni_promo_meseci_arr = explode(",", $uni_promo_meseci);
								if (($uni_price >= floatval($uni_promo_price)) && is_array($uni_promo_meseci_arr) && (intval($uni_shema_current) >= intval($uni_promo_meseci_arr[0]))){
									$uni_kop = $uni_categories_kop[$uni_key]['promo'];
									if (empty($uni_categories_kop[$uni_key]['promo'])){
										$uni_kop = $uni_categories_kop[$uni_key]['kop'];
									}
								}else{
									$uni_kop = $uni_categories_kop[$uni_key]['kop'];
								}
							}
						}else{
							$uni_kop = $uni_categories_kop[$uni_key]['kop'];
						}
					} else {
						$uni_kop = '';
					}

					if ($uni_kop == '') {
						return null;
					}

					////////////////////////////////////////////////////////////////////////////
					$paramsunicalc = $this->getCachedUniCalculation($uni_unicid, $deviceis);

					if (empty($paramsunicalc)) {
						return null;
					}

					$uni_param_kimb = $uni_categories_kop[$uni_key]['kimb'];
					$uni_param_kimb_3 = $uni_categories_kop[$uni_key]['stats']['kimb_3'];
					$uni_param_glp_3 = $uni_categories_kop[$uni_key]['stats']['glp_3'];
					$uni_param_kimb_4 = $uni_categories_kop[$uni_key]['stats']['kimb_4'];
					$uni_param_glp_4 = $uni_categories_kop[$uni_key]['stats']['glp_4'];
					$uni_param_kimb_5 = $uni_categories_kop[$uni_key]['stats']['kimb_5'];
					$uni_param_glp_5 = $uni_categories_kop[$uni_key]['stats']['glp_5'];
					$uni_param_kimb_6 = $uni_categories_kop[$uni_key]['stats']['kimb_6'];
					$uni_param_glp_6 = $uni_categories_kop[$uni_key]['stats']['glp_6'];
					$uni_param_kimb_9 = $uni_categories_kop[$uni_key]['stats']['kimb_9'];
					$uni_param_glp_9 = $uni_categories_kop[$uni_key]['stats']['glp_9'];
					$uni_param_kimb_10 = $uni_categories_kop[$uni_key]['stats']['kimb_10'];
					$uni_param_glp_10 = $uni_categories_kop[$uni_key]['stats']['glp_10'];
					$uni_param_kimb_12 = $uni_categories_kop[$uni_key]['stats']['kimb_12'];
					$uni_param_glp_12 = $uni_categories_kop[$uni_key]['stats']['glp_12'];
					$uni_param_kimb_15 = $uni_categories_kop[$uni_key]['stats']['kimb_15'];
					$uni_param_glp_15 = $uni_categories_kop[$uni_key]['stats']['glp_15'];
					$uni_param_kimb_18 = $uni_categories_kop[$uni_key]['stats']['kimb_18'];
					$uni_param_glp_18 = $uni_categories_kop[$uni_key]['stats']['glp_18'];
					$uni_param_kimb_24 = $uni_categories_kop[$uni_key]['stats']['kimb_24'];
					$uni_param_glp_24 = $uni_categories_kop[$uni_key]['stats']['glp_24'];
					$uni_param_kimb_30 = $uni_categories_kop[$uni_key]['stats']['kimb_30'];
					$uni_param_glp_30 = $uni_categories_kop[$uni_key]['stats']['glp_30'];
					$uni_param_kimb_36 = $uni_categories_kop[$uni_key]['stats']['kimb_36'];
					$uni_param_glp_36 = $uni_categories_kop[$uni_key]['stats']['glp_36'];

					if ($uni_categories_kop[$uni_key]['kimb_time'] == ""){
						$uni_param_kimb_time = 0;
					}else{
						$uni_param_kimb_time = $uni_categories_kop[$uni_key]['kimb_time'];
					}
					$current_time = time() - 86400;

					if (intval($current_time) > intval($uni_param_kimb_time)){
						if ($paramsuni['uni_sertificat'] == "Yes"){
							$keyFile = _PS_MODULE_DIR_ . 'unipayment/keys/avalon_private_key.pem';
							$certFile = _PS_MODULE_DIR_ . "unipayment/keys/avalon_cert.pem";
						}
						$uni_kimb = curl_init();
						if ($paramsuni['uni_sertificat'] == "Yes"){
							curl_setopt_array($uni_kimb, array(
								CURLOPT_URL => $uni_service . "getCoeff",
								CURLOPT_SSLKEY => $keyFile,
								CURLOPT_SSLKEYPASSWD => "1234",
								CURLOPT_SSLCERT => $certFile,
								CURLOPT_SSLCERTPASSWD => "1234",
								CURLOPT_SSLVERSION => 6,
								CURLOPT_RETURNTRANSFER => true,
								CURLOPT_ENCODING => "",
								CURLOPT_MAXREDIRS => 3,
								CURLOPT_TIMEOUT => 6,
								CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
								CURLOPT_CUSTOMREQUEST => "POST",
								CURLOPT_POSTFIELDS => "user=" . $uni_user . "&pass=" . $uni_password . "&onlineProductCode=" . $uni_kop,
								CURLOPT_HTTPHEADER => array(
									"Content-Type: application/x-www-form-urlencoded",
									"cache-control: no-cache"
								),
							));
						}else{
							curl_setopt_array($uni_kimb, array(
								CURLOPT_URL => $uni_service . "getCoeff",
								CURLOPT_SSLVERSION => 6,
								CURLOPT_RETURNTRANSFER => true,
								CURLOPT_ENCODING => "",
								CURLOPT_MAXREDIRS => 3,
								CURLOPT_TIMEOUT => 6,
								CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
								CURLOPT_CUSTOMREQUEST => "POST",
								CURLOPT_POSTFIELDS => "user=" . $uni_user . "&pass=" . $uni_password . "&onlineProductCode=" . $uni_kop,
								CURLOPT_HTTPHEADER => array(
									"Content-Type: application/x-www-form-urlencoded",
									"cache-control: no-cache"
								),
							));
						}
						$responsekimb = curl_exec($uni_kimb);
						$err = curl_error($uni_kimb);
						curl_close($uni_kimb);

						$kimb_obj = json_decode($responsekimb);
						$kimb = 0;
						if (!empty($kimb_obj->coeffList)){
							if (!empty($kimb_obj->coeffList[0])){
								$kimb = floatval($kimb_obj->coeffList[0]->coeff);
								foreach ($kimb_obj->coeffList as $kimb_obj_item){
									if (
										$kimb_obj_item->installmentCount == 3 || 
										$kimb_obj_item->installmentCount == 4 || 
										$kimb_obj_item->installmentCount == 5 || 
										$kimb_obj_item->installmentCount == 6 || 
										$kimb_obj_item->installmentCount == 9 || 
										$kimb_obj_item->installmentCount == 10 || 
										$kimb_obj_item->installmentCount == 12 || 
										$kimb_obj_item->installmentCount == 18 || 
										$kimb_obj_item->installmentCount == 24 || 
										$kimb_obj_item->installmentCount == 30 || 
										$kimb_obj_item->installmentCount == 36 
									){
										if ($kimb_obj_item->installmentCount == $uni_shema_current){
											$kimb = floatval($kimb_obj_item->coeff);
										}
										$uni_categories_kop[$uni_key]['stats']['kimb_' . $kimb_obj_item->installmentCount] = strval($kimb_obj_item->coeff);
										$uni_categories_kop[$uni_key]['stats']['glp_' . $kimb_obj_item->installmentCount] = strval($kimb_obj_item->interestPercent);
									}
								}
							}
						}

						$uni_categories_kop[$uni_key]['kimb'] = strval($kimb);
						$uni_categories_kop[$uni_key]['kimb_time'] = strval(time());
						$jsondata = json_encode($uni_categories_kop, JSON_PRETTY_PRINT);
						file_put_contents(_PS_MODULE_DIR_ . 'unipayment/keys/kop.json', $jsondata);
					}else{
						$kimb = floatval($uni_param_kimb);
					}

					$uni_mesecna = number_format($uni_price * $kimb, 2, ".", "");
					$uni_mesecna_3 = number_format($uni_price * floatval($uni_param_kimb_3), 2, ".", "");
					$uni_mesecna_4 = number_format($uni_price * floatval($uni_param_kimb_4), 2, ".", "");
					$uni_mesecna_5 = number_format($uni_price * floatval($uni_param_kimb_5), 2, ".", "");
					$uni_mesecna_6 = number_format($uni_price * floatval($uni_param_kimb_6), 2, ".", "");
					$uni_mesecna_9 = number_format($uni_price * floatval($uni_param_kimb_9), 2, ".", "");
					$uni_mesecna_10 = number_format($uni_price * floatval($uni_param_kimb_10), 2, ".", "");
					$uni_mesecna_12 = number_format($uni_price * floatval($uni_param_kimb_12), 2, ".", "");
					$uni_mesecna_15 = number_format($uni_price * floatval($uni_param_kimb_15), 2, ".", "");
					$uni_mesecna_18 = number_format($uni_price * floatval($uni_param_kimb_18), 2, ".", "");
					$uni_mesecna_24 = number_format($uni_price * floatval($uni_param_kimb_24), 2, ".", "");
					$uni_mesecna_30 = number_format($uni_price * floatval($uni_param_kimb_30), 2, ".", "");
					$uni_mesecna_36 = number_format($uni_price * floatval($uni_param_kimb_36), 2, ".", "");

					switch ($uni_eur) {
						case 0:
							break;
						case 1:
							if ($uni_currency_code == "EUR") {
								$uni_mesecna = $uni_mesecna * 1.95583;
							}
							break;
						case 2:
						case 3:
							if ($uni_currency_code == "BGN") {
								$uni_mesecna = $uni_mesecna / 1.95583;
							}
							break;
					}

					$uni_mesecna_second = 0;
					$uni_price_second = 0;
					$uni_sign = 'лева';
					$uni_sign_second = 'евро';
					switch ($uni_eur) {
						case 0:
							$uni_mesecna_second = 0;
							$uni_price_second = 0;
							$uni_sign = 'лева';
							$uni_sign_second = 'евро';
							break;
						case 1:
							$uni_price_second = number_format($uni_price / 1.95583, 2, ".", "");
							$uni_mesecna_second = number_format($uni_mesecna / 1.95583, 2, ".", "");
							$uni_sign = 'лева';
							$uni_sign_second = 'евро';
							break;
						case 2:
							$uni_price_second = number_format($uni_price * 1.95583, 2, ".", "");
							$uni_mesecna_second = number_format($uni_mesecna * 1.95583, 2, ".", "");
							$uni_sign = 'евро';
							$uni_sign_second = 'лева';
							break;
						case 3:
							$uni_price_second = 0;
							$uni_mesecna_second = 0;
							$uni_sign = 'евро';
							$uni_sign_second = 'лева';
							break;
					}

					$uni_minstojnost = floatval($paramsuni['uni_minstojnost']);
					$uni_maxstojnost = floatval($paramsuni['uni_maxstojnost']);
					$uni_zaglavie = $paramsuni['uni_zaglavie'];
					$uni_button_position = $paramsuni['uni_button_position'];
					$uni_vnoska = $paramsuni['uni_vnoska'];
					$uni_reklama_url = $paramsunicalc['uni_reklama_url'];
					$uni_picture = _PS_BASE_URL_ . "/modules/unipayment/css/uni.png";
					$uni_proces1 = intval($paramsuni['uni_proces1']);
					$uni_meseci_3 = intval($paramsuni['uni_meseci_3']);
					$uni_meseci_4 = intval($paramsuni['uni_meseci_4']);
					$uni_meseci_5 = intval($paramsuni['uni_meseci_5']);
					$uni_meseci_6 = intval($paramsuni['uni_meseci_6']);
					$uni_meseci_9 = intval($paramsuni['uni_meseci_9']);
					$uni_meseci_10 = intval($paramsuni['uni_meseci_10']);
					$uni_meseci_12 = intval($paramsuni['uni_meseci_12']);
					$uni_meseci_15 = intval($paramsuni['uni_meseci_15']);
					$uni_meseci_18 = intval($paramsuni['uni_meseci_18']);
					$uni_meseci_24 = intval($paramsuni['uni_meseci_24']);
					$uni_meseci_30 = intval($paramsuni['uni_meseci_30']);
					$uni_meseci_36 = intval($paramsuni['uni_meseci_36']);

					$uni_mesecna_current = "uni_mesecna_$uni_shema_current";
					$uni_param_glp_current = "uni_param_glp_$uni_shema_current";
					$uni_gpr_current = "uni_gpr_$uni_shema_current";
					$host = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'];
					$uni_mini_logo = $host . "/modules/unipayment/css/uni_mini_logo.png";
					$uniGetProductLink = $this->context->link->getModuleLink('unipayment', 'getproduct', array());

					if($deviceis == "mobile"){
						$modalpayment_content_uni = "modalpaymentm_content_uni";
						$uni_body = "unim_body";
						$uni_title_head = "unim_title_head";
						$uni_title = "unim_title";
						$uni_calc = "unim_calc";
						$uni_calc_back = "unim_calc_back";
						$uni_gpr_container = "unim_gpr_container";
						$uni_gpr_container_row = 'unim_gpr_container_row';
						$uni_gpr_column = "unim_gpr_column";
						$uni_gpr_column_right = "unim_gpr_column_right";
						$uni_txt_right = "unim_txt_right";
						$uni_panel_help_text = "unim_panel_help_text";
						$uni_btn_primary = "unim_btn_primary";
						$uni_btn_primary_inner = "unim_btn_primary_inner";
						$notify_badge = "notifym-badge";
						$uni_btn_seccondary = "unim_btn_seccondary";
						$uni_btn_seccondary_inner = "unim_btn_seccondary_inner";
						$uni_meseci_txt = "Брой месеци *";
						$uni_vnoska_txt = "Погасителна вноска";
					} else {
						$modalpayment_content_uni = "modalpayment_content_uni";
						$uni_body = "uni_body";
						$uni_title_head = "uni_title_head";
						$uni_title = "uni_title";
						$uni_calc = "uni_calc";
						$uni_calc_back = "uni_calc_back";
						$uni_gpr_container = "uni_gpr_container";
						$uni_gpr_container_row = 'uni_gpr_container_row';
						$uni_gpr_column = "uni_gpr_column";
						$uni_gpr_column_right = "uni_gpr_column_right";
						$uni_txt_right = "uni_txt_right";
						$uni_panel_help_text = "uni_panel_help_text";
						$uni_btn_primary = "uni_btn_primary";
						$uni_btn_primary_inner = "uni_btn_primary_inner";
						$notify_badge = "notify-badge";
						$uni_btn_seccondary = "uni_btn_seccondary";
						$uni_btn_seccondary_inner = "uni_btn_seccondary_inner";
						$uni_meseci_txt = "Брой месеци за погасяване *";
						$uni_vnoska_txt = "Размер на погасителна вноска";
					}

					$this->context->smarty->assign(
						array(
							'unipayment_unicid' => $unipayment_unicid,
							'uni_cart' => $uni_cart,
							'uni_minstojnost' => $uni_minstojnost,
							'uni_price' => $uni_price,
							'uni_maxstojnost' => $uni_maxstojnost,
							'uni_zaglavie' => $uni_zaglavie,
							'uni_vnoska' => $uni_vnoska,
							'uni_mesecna' => $uni_mesecna,
							'uni_product_id' => $product_id,
							'uni_reklama_url' => $uni_reklama_url,
							'uni_mod_version' => $uni_mod_version,
							'uni_picture' => $uni_picture,
							'uni_mesecna_3' => $uni_mesecna_3,
							'uni_param_glp_3' => $uni_param_glp_3,
							'uni_param_kimb_3' => $uni_param_kimb_3,
							'uni_mesecna_4' => $uni_mesecna_4,
							'uni_param_glp_4' => $uni_param_glp_4,
							'uni_param_kimb_4' => $uni_param_kimb_4,
							'uni_mesecna_5' => $uni_mesecna_5,
							'uni_param_glp_5' => $uni_param_glp_5,
							'uni_param_kimb_5' => $uni_param_kimb_5,
							'uni_mesecna_6' => $uni_mesecna_6,
							'uni_param_glp_6' => $uni_param_glp_6,
							'uni_param_kimb_6' => $uni_param_kimb_6,
							'uni_mesecna_9' => $uni_mesecna_9,
							'uni_param_glp_9' => $uni_param_glp_9,
							'uni_param_kimb_9' => $uni_param_kimb_9,
							'uni_mesecna_10' => $uni_mesecna_10,
							'uni_param_glp_10' => $uni_param_glp_10,
							'uni_param_kimb_10' => $uni_param_kimb_10,
							'uni_mesecna_12' => $uni_mesecna_12,
							'uni_param_glp_12' => $uni_param_glp_12,
							'uni_param_kimb_12' => $uni_param_kimb_12,
							'uni_mesecna_15' => $uni_mesecna_15,
							'uni_param_glp_15' => $uni_param_glp_15,
							'uni_param_kimb_15' => $uni_param_kimb_15,
							'uni_mesecna_18' => $uni_mesecna_18,
							'uni_param_glp_18' => $uni_param_glp_18,
							'uni_param_kimb_18' => $uni_param_kimb_18,
							'uni_mesecna_24' => $uni_mesecna_24,
							'uni_param_glp_24' => $uni_param_glp_24,
							'uni_param_kimb_24' => $uni_param_kimb_24,
							'uni_mesecna_30' => $uni_mesecna_30,
							'uni_param_glp_30' => $uni_param_glp_30,
							'uni_param_kimb_30' => $uni_param_kimb_30,
							'uni_mesecna_36' => $uni_mesecna_36,
							'uni_param_glp_36' => $uni_param_glp_36,
							'uni_param_kimb_36' => $uni_param_kimb_36,
							'uni_shema_current' => $uni_shema_current,
							'uni_meseci_3' => $uni_meseci_3,
							'uni_meseci_4' => $uni_meseci_4,
							'uni_meseci_5' => $uni_meseci_5,
							'uni_meseci_6' => $uni_meseci_6,
							'uni_meseci_9' => $uni_meseci_9,
							'uni_meseci_10' => $uni_meseci_10,
							'uni_meseci_12' => $uni_meseci_12,
							'uni_meseci_15' => $uni_meseci_15,
							'uni_meseci_18' => $uni_meseci_18,
							'uni_meseci_24' => $uni_meseci_24,
							'uni_meseci_30' => $uni_meseci_30,
							'uni_meseci_36' => $uni_meseci_36,
							'uni_mini_logo' => $uni_mini_logo,
							'modalpayment_content_uni' => $modalpayment_content_uni,
							'uni_body' => $uni_body,
							'uni_gpr_container' => $uni_gpr_container,
							'uni_title_head' => $uni_title_head,
							'uni_title' => $uni_title,
							'uni_calc_back' => $uni_calc_back,
							'uni_calc' => $uni_calc,
							'uni_gpr_container_row' => $uni_gpr_container_row,
							'uni_gpr_column' => $uni_gpr_column,
							'uni_gpr_column_right' => $uni_gpr_column_right,
							'uni_price_first' => $uni_price_first,
							'uni_price_last' => $uni_price_last,
							'uni_meseci_txt' => $uni_meseci_txt,
							'uni_txt_right' => $uni_txt_right,
							'uni_vnoska_txt' => $uni_vnoska_txt,
							'uni_mesecna_current_first' => $uni_mesecna_current_first,
							'uni_mesecna_current_last' => $uni_mesecna_current_last,
							'uni_param_glp_current_first' => $uni_param_glp_current_first,
							'uni_gpr_current_first' => $uni_gpr_current_first,
							'uni_panel_help_text' => $uni_panel_help_text,
							'uni_btn_seccondary' => $uni_btn_seccondary,
							'uni_btn_seccondary_inner' => $uni_btn_seccondary_inner,
							'uni_btn_primary' => $uni_btn_primary,
							'notify_badge' => $notify_badge,
							'uni_btn_primary_inner' => $uni_btn_primary_inner,
							'uni_eur' => $uni_eur,
							'uni_currency_code' => $uni_currency_code,
							'uni_sign' => $uni_sign,
							'uni_mesecna_second' => $uni_mesecna_second,
							'uni_sign_second' => $uni_sign_second,
							'uni_price_second' => $uni_price_second,
							'uni_get_product_link' => $uniGetProductLink,
							'unipayment_gap' => $unipayment_gap
						)
					);
					return $this->display(__FILE__, 'unipayment.tpl');
				}else{
					return null;
				}
			} else {
				return null;
			}
		}

		public function hookDisplayLeftColumnProduct($params) {
			return $this->hookDisplayRightColumnProduct($params);
		}

		public function hookDisplayReassurance($params) {
			return $this->hookDisplayRightColumnProduct($params);
		}

		public function hookPaymentReturn($params) {
			if (!$this->active)
			return;

			$state = $params['objOrder']->getCurrentState();
			if (in_array($state, array(Configuration::get('PS_OS_UNIPAYMENT'), Configuration::get('PS_OS_OUTOFSTOCK'), Configuration::get('PS_OS_OUTOFSTOCK_UNPAID'))))
			{
				$unilogo = _PS_BASE_URL_ . "/modules/unipayment/css/uni_logo.jpg";
				if (null !== Tools::getValue('uni_proces1')) {
					$uni_proces1 = Tools::getValue('uni_proces1');
				} else {
					$uni_proces1 = '';
				}
				if (null !== Tools::getValue('uni_application')) {
					$uni_application = Tools::getValue('uni_application');
				} else {
					$uni_application = '';
				}
				if (null !== Tools::getValue('uni_api')) {
					$uni_api = Tools::getValue('uni_api');
				} else {
					$uni_api = '';
				}
				if (null !== Tools::getValue('uni_proces2')) {
					$uni_proces2 = Tools::getValue('uni_proces2');
				} else {
					$uni_proces2 = '';
				}
				$uni_plaintext_64 = Tools::getValue('uniresult');
				if (!$uni_plaintext_64) {
					/* Override suhosin.get.max_value_length*/
					$params = explode('&', $_SERVER['QUERY_STRING']);
					foreach ($params as $pair) {
						list($key, $value) = explode('=', $pair);
						if ($key == 'uniresult') {
							$uni_plaintext_64 = $value;
						}
					}
					$uni_plaintext = $uni_plaintext_64;
				}else{
					$uni_plaintext = $uni_plaintext_64;
				}

				$this->smarty->assign(array(
					'uni_status' => 'ok',
					'uni_pause_txt' => 'Ще бъдете прехвърлени към UNI Credit.',
					'uni_logo' => $unilogo,
					'uni_proces1' => $uni_proces1,
					'uni_application' => $uni_application,
					'uni_api' => $uni_api,
					'uni_proces2' => $uni_proces2,
					'result' => $uni_plaintext
				));
			}
			else
				$this->smarty->assign('uni_status', 'failed');
			return $this->display(__FILE__, 'payment_return.tpl');
		}

		public function isProductInCategories($categories_id=array(), $prod_categories_id=array()) {
			if ($categories_id[0] != ""){
				if ($prod_categories_id[0] != 0){
					foreach ($prod_categories_id as $prod_category_id){
						if (in_array($prod_category_id,$categories_id)){
							return true;
						}
					}
				}
			}
			return false;
		}

		function RATE($nper, $pmt, $pv, $fv = 0.0, $type = 0, $guess = 0.1)
		{
			$rate = $guess;
			if (abs($rate) < UNI_FINANCIAL_PRECISION) {
				$y = $pv * (1 + $nper * $rate) + $pmt * (1 + $rate * $type) * $nper + $fv;
			} else {
				$f = exp($nper * log(1 + $rate));
				$y = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;
			}
			$y0 = $pv + $pmt * $nper + $fv;
			$y1 = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;
			// find root by secant method
			$i  = $x0 = 0.0;
			$x1 = $rate;
			while ((abs($y0 - $y1) > UNI_FINANCIAL_PRECISION) && ($i < UNI_FINANCIAL_MAX_ITERATIONS)) {
				$rate = ($y1 * $x0 - $y0 * $x1) / ($y1 - $y0);
				$x0 = $x1;
				$x1 = $rate;
				if (abs($rate) < UNI_FINANCIAL_PRECISION) {
					$y = $pv * (1 + $nper * $rate) + $pmt * (1 + $rate * $type) * $nper + $fv;
				} else {
					$f = exp($nper * log(1 + $rate));
					$y = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;
				}
				$y0 = $y1;
				$y1 = $y;
				++$i;
			}
			return $rate;
		}
		
		public function getCachedUniParams($cid, $force_reload = false) {
			$cache_file = _PS_MODULE_DIR_ . 'unipayment/keys/params_' . md5($cid) . '.json';
			if (!$force_reload && file_exists($cache_file) && (time() - filemtime($cache_file)) < 600) {
				return json_decode(file_get_contents($cache_file), true);
			}

			$uni_ch = curl_init();
			curl_setopt($uni_ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($uni_ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($uni_ch, CURLOPT_MAXREDIRS, 3);
			curl_setopt($uni_ch, CURLOPT_TIMEOUT, 6);
			curl_setopt($uni_ch, CURLOPT_URL, $this->uni_liveurl . '/function/getparameters.php?cid=' . $cid);

			$response = curl_exec($uni_ch);
			$httpCode = curl_getinfo($uni_ch, CURLINFO_HTTP_CODE);
			curl_close($uni_ch);
			if ($response === false || $httpCode !== 200) {
				return null;
			}
			$paramsuni = json_decode($response, true);
			if ($paramsuni === null) {
				return null;
			}

			file_put_contents($cache_file, $response);
			return $paramsuni;
		}

		public function getCachedUniCalculation($cid, $deviceis, $force_reload = false) {
			$cache_file = _PS_MODULE_DIR_ . 'unipayment/keys/calc_' . md5($cid . '_' . $deviceis) . '.json';
			if (!$force_reload && file_exists($cache_file) && (time() - filemtime($cache_file)) < 600) {
				return json_decode(file_get_contents($cache_file), true);
			}

			$uni_ch_calc = curl_init();
			curl_setopt($uni_ch_calc, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($uni_ch_calc, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($uni_ch_calc, CURLOPT_MAXREDIRS, 3);
			curl_setopt($uni_ch_calc, CURLOPT_TIMEOUT, 6);
			curl_setopt($uni_ch_calc, CURLOPT_URL, $this->uni_liveurl . '/function/getcalculation.php?cid=' . $cid . '&deviceis=' . $deviceis );

			$response = curl_exec($uni_ch_calc);
			$httpCode = curl_getinfo($uni_ch_calc, CURLINFO_HTTP_CODE);
			curl_close($uni_ch_calc);
			if ($response === false || $httpCode !== 200) {
				return null;
			}
			$paramsuni = json_decode($response, true);
			if ($paramsuni === null) {
				return null;
			}

			file_put_contents($cache_file, $response);
			return json_decode($paramsuni);
		}

		public function getKopData($reload) {
			$all_categories = $this->getAllCategories((int) Configuration::get('PS_HOME_CATEGORY'));

			$uni_categories = array();
			$uni_categories_kop = array();
			foreach ($all_categories as $category_id) {
				$category = new Category((int) $category_id, $this->context->language->id);
				if ($reload) {
					$uni_categories[] = array (
						'category_id' => $category->id,
						'kop'         => '',
						'promo'       => '',
						'kimb'        => '',
						'kimb_time'   => '',
						'stats'       => array (
							'kimb_3'  =>  '',
							'glp_3'   =>    '',
							'kimb_4'  =>  '',
							'glp_4'   =>    '',
							'kimb_5'  =>  '',
							'glp_5'   =>    '',
							'kimb_6'  =>    '',
							'glp_6'   =>    '',
							'kimb_9'  =>    '',
							'glp_9'   =>    '',
							'kimb_10' =>    '',
							'glp_10'  =>    '',
							'kimb_12' =>    '',
							'glp_12'  =>    '',
							'kimb_15' =>    '',
							'glp_15'  =>    '',
							'kimb_18' =>    '',
							'glp_18'  =>    '',
							'kimb_24' =>    '',
							'glp_24'  =>    '',
							'kimb_30' =>    '',
							'glp_30'  =>    '',
							'kimb_36' =>    '',
							'glp_36'  =>    ''
						)
					);
				} else {
					$uni_categories[] = array (
						'category_id' => $category->id,
						'name'        => $category->name,
						'kop'         => '',
						'promo'       => '',
						'kimb'        => '',
						'kimb_time'   => '',
						'stats'       => array (
							'kimb_3'  =>  '',
							'glp_3'   =>    '',
							'kimb_4'  =>  '',
							'glp_4'   =>    '',
							'kimb_5'  =>  '',
							'glp_5'   =>    '',
							'kimb_6'  =>    '',
							'glp_6'   =>    '',
							'kimb_9'  =>    '',
							'glp_9'   =>    '',
							'kimb_10' =>    '',
							'glp_10'  =>    '',
							'kimb_12' =>    '',
							'glp_12'  =>    '',
							'kimb_15' =>    '',
							'glp_15'  =>    '',
							'kimb_18' =>    '',
							'glp_18'  =>    '',
							'kimb_24' =>    '',
							'glp_24'  =>    '',
							'kimb_30' =>    '',
							'glp_30'  =>    '',
							'kimb_36' =>    '',
							'glp_36'  =>    ''
						)
					);
				}
			}

			if (file_exists(_PS_MODULE_DIR_ . 'unipayment/keys/kop.json')) {
				$kopdata = file_get_contents(_PS_MODULE_DIR_ . 'unipayment/keys/kop.json');
				$uni_categories_kop = json_decode($kopdata, true);
				for ($i = 0; $i < sizeof($uni_categories); $i++) {
					foreach ($uni_categories_kop as $uni_category_kop) {
						if ((int)$uni_categories[$i]['category_id'] == (int)$uni_category_kop['category_id']) {
							$uni_categories[$i]['kop'] = $uni_category_kop['kop'];
							$uni_categories[$i]['promo'] = $uni_category_kop['promo'];
							$uni_categories[$i]['kimb'] = $reload ? '' : $uni_category_kop['kimb'];
							$uni_categories[$i]['kimb_time'] = $reload ? '' : $uni_category_kop['kimb_time'];
							$uni_categories[$i]['stats']['kimb_3'] = $reload ? '' : $uni_category_kop['stats']['kimb_3'];
							$uni_categories[$i]['stats']['glp_3'] = $reload ? '' : $uni_category_kop['stats']['glp_3'];
							$uni_categories[$i]['stats']['kimb_4'] = $reload ? '' : $uni_category_kop['stats']['kimb_4'];
							$uni_categories[$i]['stats']['glp_4'] = $reload ? '' : $uni_category_kop['stats']['glp_4'];
							$uni_categories[$i]['stats']['kimb_5'] = $reload ? '' : $uni_category_kop['stats']['kimb_5'];
							$uni_categories[$i]['stats']['glp_5'] = $reload ? '' : $uni_category_kop['stats']['glp_5'];
							$uni_categories[$i]['stats']['kimb_6'] = $reload ? '' : $uni_category_kop['stats']['kimb_6'];
							$uni_categories[$i]['stats']['glp_6'] = $reload ? '' : $uni_category_kop['stats']['glp_6'];
							$uni_categories[$i]['stats']['kimb_9'] = $reload ? '' : $uni_category_kop['stats']['kimb_9'];
							$uni_categories[$i]['stats']['glp_9'] = $reload ? '' : $uni_category_kop['stats']['glp_9'];
							$uni_categories[$i]['stats']['kimb_10'] = $reload ? '' : $uni_category_kop['stats']['kimb_10'];
							$uni_categories[$i]['stats']['glp_10'] = $reload ? '' : $uni_category_kop['stats']['glp_10'];
							$uni_categories[$i]['stats']['kimb_12'] = $reload ? '' : $uni_category_kop['stats']['kimb_12'];
							$uni_categories[$i]['stats']['glp_12'] = $reload ? '' : $uni_category_kop['stats']['glp_12'];
							$uni_categories[$i]['stats']['kimb_15'] = $reload ? '' : $uni_category_kop['stats']['kimb_15'];
							$uni_categories[$i]['stats']['glp_15'] = $reload ? '' : $uni_category_kop['stats']['glp_15'];
							$uni_categories[$i]['stats']['kimb_18'] = $reload ? '' : $uni_category_kop['stats']['kimb_18'];
							$uni_categories[$i]['stats']['glp_18'] = $reload ? '' : $uni_category_kop['stats']['glp_18'];
							$uni_categories[$i]['stats']['kimb_24'] = $reload ? '' : $uni_category_kop['stats']['kimb_24'];
							$uni_categories[$i]['stats']['glp_24'] = $reload ? '' : $uni_category_kop['stats']['glp_24'];
							$uni_categories[$i]['stats']['kimb_30'] = $reload ? '' : $uni_category_kop['stats']['kimb_30'];
							$uni_categories[$i]['stats']['glp_30'] = $reload ? '' : $uni_category_kop['stats']['glp_30'];
							$uni_categories[$i]['stats']['kimb_36'] = $reload ? '' : $uni_category_kop['stats']['kimb_36'];
							$uni_categories[$i]['stats']['glp_36'] = $reload ? '' : $uni_category_kop['stats']['glp_36'];
							break;
						}
					}
				}
			}

			return $uni_categories;
		}
	}
