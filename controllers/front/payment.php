<?php
	/**
		* @File: payment.php
		* @Author: Ilko Ivanov
		* @Author e-mail: ilko.iv@gmail.com
		* @Publisher: Avalon Ltd
		* @Publisher e-mail: home@avalonbg.com
		* @Owner: Avalon Ltd
		* @Version: 1.4.1
	*/
/**
 * @since 1.5.0
 */
class UnipaymentPaymentModuleFrontController extends ModuleFrontController
{
	public $ssl = true;
	public $display_column_left = false;
	public $uni_liveurl = "https://unicreditconsumerfinancing.info";
	
	/**
	 * @see FrontController::initContent()
	 */
	public function initContent() {
		parent::initContent();
		
		$cart = $this->context->cart;
		$uni_price = $cart->getOrderTotal(true, Cart::ONLY_PRODUCTS);
		$uni_unicid = (string)Configuration::get('unipayment_unicid');
		$module = Module::getInstanceByName('unipayment');
		$version = $module->version;
		
		$uni_ch = curl_init();
		curl_setopt($uni_ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($uni_ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($uni_ch, CURLOPT_MAXREDIRS, 2);
		curl_setopt($uni_ch, CURLOPT_TIMEOUT, 5);
		curl_setopt($uni_ch, CURLOPT_URL, $this->uni_liveurl . '/function/getparameters.php?cid='.$uni_unicid);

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

		if (!$this->module->checkCurrency($cart))
			Tools::redirect('index.php?controller=order');
		
		$uni_products = $cart->getProducts(true);
		$uni_product = $uni_products[0];
		$langID = $this->context->language->id;
		$uni_product_id = $uni_product['id_product'];
		$product = new Product((int) $uni_product_id, false, $langID);
		$uni_product_cat_id = $product->id_category_default;
		
		if (intval($paramsuni['uni_testenv']) == 1){
			$uni_service = $paramsuni['uni_test_service'];
		}else{
			$uni_service = $paramsuni['uni_production_service'];
		}
		
		$link_to_calculateuni = $this->context->link->getModuleLink('unipayment', 'calculateuni', array());
		
		$uni_firstname = isset($this->context->customer->firstname) ? $this->context->customer->firstname : '';
		$uni_lastname = isset($this->context->customer->lastname) ? $this->context->customer->lastname : '';
		$uni_addresses = $this->context->customer->getAddresses($this->context->customer->id_lang);
		$uni_address_delivery_id = isset($this->context->cart->id_address_delivery) ? $this->context->cart->id_address_delivery : '';
		$uni_address_invoice_id = isset($this->context->cart->id_address_invoice) ? $this->context->cart->id_address_invoice : '';
		foreach ($uni_addresses as $uni_address){
			if ($uni_address['id_address'] == $uni_address_delivery_id){
				$uni_shipping_addresses = $uni_address;
			}
			if ($uni_address['id_address'] == $uni_address_invoice_id){
				$uni_billing_addresses = $uni_address;
			}
		}
		$uni_phone = isset($uni_shipping_addresses['phone']) ? $uni_shipping_addresses['phone'] : '';
		$uni_email = isset($this->context->customer->email) ? $this->context->customer->email : '';
		
		$uni_eur = (int)$paramsuni['uni_eur'];
		$uni_currency_code = $this->context->currency->iso_code;
		
		switch ($uni_eur) {
			case 0:
				break;
			case 1:
				if ($uni_currency_code == "EUR") {
					$uni_price = $uni_price * 1.95583;
				}
				break;
			case 2:
			case 3:
				if ($uni_currency_code == "BGN") {
					$uni_price = $uni_price / 1.95583;
				}
				break;
		}
		
		$uni_price_second = 0;
		$uni_sign = 'лева';
		$uni_sign_second = 'евро';
		switch ($uni_eur) {
			case 0:
				$uni_price_second = 0;
				$uni_sign = 'лева';
				$uni_sign_second = 'евро';
				break;
			case 1:
				$uni_price_second = number_format($uni_price / 1.95583, 2, ".", "");
				$uni_sign = 'лева';
				$uni_sign_second = 'евро';
				break;
			case 2:
				$uni_price_second = number_format($uni_price * 1.95583, 2, ".", "");
				$uni_sign = 'евро';
				$uni_sign_second = 'лева';
				break;
			case 3:
				$uni_price_second = 0;
				$uni_sign = 'евро';
				$uni_sign_second = 'лева';
				break;
		}
		
		$this->context->smarty->assign(array(
			'uni_nbProducts' => $cart->nbProducts(),
			'uni_this_path' => $this->module->getPathUri(),
			'uni_this_path_bw' => $this->module->getPathUri(),
			'uni_this_path_ssl' => Tools::getShopDomainSsl(true, true).__PS_BASE_URI__.'modules/'.$this->module->name.'/',
			'uni_liveurl' => $this->uni_liveurl,
			'uni_unicid' => $uni_unicid,
			'uni_proces1' => $paramsuni['uni_proces1'],
			'uni_total' => $uni_price,
			'uni_first_vnoska' => $paramsuni['uni_first_vnoska'],
			'uni_proces2' => $paramsuni['uni_proces2'],
			'uni_firstname' => $uni_firstname,
			'uni_lastname' => $uni_lastname,
			'uni_phone' => $uni_phone,
			'uni_email' => $uni_email,
			'uni_mod_version' => $version,
			'uni_promo' => $paramsuni['uni_promo'],
			'uni_promo_data' => $paramsuni['uni_promo_data'],
			'uni_promo_meseci_znak' => $paramsuni['uni_promo_meseci_znak'],
			'uni_promo_meseci' => $paramsuni['uni_promo_meseci'],
			'uni_promo_price' => $paramsuni['uni_promo_price'],
			'uni_product_cat_id' => $uni_product_cat_id,
			'uni_service' => $uni_service,
			'uni_user' => htmlspecialchars_decode($paramsuni['uni_user']),
			'uni_password' => htmlspecialchars_decode($paramsuni['uni_password']),
			'uni_sertificat' => $paramsuni['uni_sertificat'],
			'uni_real_ip' => '',
			'link_to_calculateuni' => $link_to_calculateuni,
			'uni_shema_current' => $paramsuni['uni_shema_current'],
			'uni_meseci_3' => $paramsuni['uni_meseci_3'],
			'uni_meseci_4' => $paramsuni['uni_meseci_4'],
			'uni_meseci_5' => $paramsuni['uni_meseci_5'],
			'uni_meseci_6' => $paramsuni['uni_meseci_6'],
			'uni_meseci_9' => $paramsuni['uni_meseci_9'],
			'uni_meseci_10' => $paramsuni['uni_meseci_10'],
			'uni_meseci_12' => $paramsuni['uni_meseci_12'],
			'uni_meseci_15' => $paramsuni['uni_meseci_15'],
			'uni_meseci_18' => $paramsuni['uni_meseci_18'],
			'uni_meseci_24' => $paramsuni['uni_meseci_24'],
			'uni_meseci_30' => $paramsuni['uni_meseci_30'],
			'uni_meseci_36' => $paramsuni['uni_meseci_36'],
			'uni_eur' => $uni_eur,
			'uni_sign' => $uni_sign,
			'uni_sign_second' => $uni_sign_second,
			'uni_price_second' => $uni_price_second,
			'uni_minstojnost' => $paramsuni['uni_minstojnost']
		));
		
		$this->setTemplate('payment_execution.tpl');
	}
}