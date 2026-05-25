<?php
/**
	* @File: validation.php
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
class UnipaymentValidationModuleFrontController extends ModuleFrontController {
	/**
	 * @see FrontController::postProcess()
	 */
	public $uni_liveurl = "https://unicreditconsumerfinancing.info";
 
	public function postProcess() {
		$cart = $this->context->cart;
		if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0 || !$this->module->active)
			Tools::redirect('index.php?controller=order&step=1');
		$authorized = false;
		
		foreach (Module::getPaymentModules() as $module)
			if ($module['name'] == 'unipayment')
			{
				$authorized = true;
				break;
			}
			
		if (!$authorized)
			die($this->module->l('Този метод на плащане не е достъпен.', 'validation'));
		
		$customer = new Customer($cart->id_customer);
		if (!Validate::isLoadedObject($customer))
			Tools::redirect('index.php?controller=order&step=1');
		
		$currency = $this->context->currency;
		$uni_total = (float)$cart->getOrderTotal(true, Cart::ONLY_PRODUCTS);
		$mailVars = array(
			'{bankwire_owner}' => 'owner',
			'{bankwire_details}' => nl2br('details'),
			'{bankwire_address}' => nl2br('address')
		);

		$this->module->validateOrder($cart->id, Configuration::get('PS_OS_UNIPAYMENT'), $uni_total, $this->module->displayName, NULL, $mailVars, (int)$currency->id, false, $customer->secure_key);
		$order_conf_link = $this->context->link->getPageLink('order-confirmation');
		if (strpos($order_conf_link, '?') !== FALSE) {
			$url_separator = '&';
		} else {
			$url_separator = '?';
		}

		if (null !== Tools::getValue('uni_mesecna')) {
			$uni_mesecna = Tools::getValue('uni_mesecna');
		} else {
			$uni_mesecna = '';
		}
		if (null !== Tools::getValue('uni_gpr')) {
			$uni_gpr = Tools::getValue('uni_gpr');
		} else {
			$uni_gpr = '';
		}
		if (null !== Tools::getValue('uni_glp')) {
			$uni_glp = Tools::getValue('uni_glp');
		} else {
			$uni_glp = '';
		}
		if (null !== Tools::getValue('uni_pogasitelni_vnoski')) {
			$uni_vnoski = Tools::getValue('uni_pogasitelni_vnoski');
		} else {
			$uni_vnoski = '';
		}
		if (null !== Tools::getValue('uni_parva')) {
			$uni_parva = Tools::getValue('uni_parva');
		} else {
			$uni_parva = '';
		}
		if (null !== Tools::getValue('uni_kop')) {
			$uni_kop = Tools::getValue('uni_kop');
		} else {
			$uni_kop = '';
		}
		if (null !== Tools::getValue('uni_fname')) {
			$uni_fname_get = Tools::getValue('uni_fname');
		} else {
			$uni_fname_get = '';
		}
		if (null !== Tools::getValue('uni_lname')) {
			$uni_lname_get = Tools::getValue('uni_lname');
		} else {
			$uni_lname_get = '';
		}
		if (null !== Tools::getValue('uni_phone')) {
			$uni_phone_get = Tools::getValue('uni_phone');
		} else {
			$uni_phone_get = '';
		}
		if (null !== Tools::getValue('uni_phone2')) {
			$uni_phone2_get = Tools::getValue('uni_phone2');
		} else {
			$uni_phone2_get = '';
		}
		if (null !== Tools::getValue('uni_email')) {
			$uni_email_get = Tools::getValue('uni_email');
		} else {
			$uni_email_get = '';
		}
		if (null !== Tools::getValue('uni_egn')) {
			$uni_egn_get = Tools::getValue('uni_egn');
		} else {
			$uni_egn_get = '';
		}
		if (null !== Tools::getValue('uni_description')) {
			$uni_description_get = Tools::getValue('uni_description');
		} else {
			$uni_description_get = '';
		}
		
		$order_id = $this->module->currentOrder;
		if ($order_id != 0){
			$uni_unicid = (string)Configuration::get('unipayment_unicid');
			$uni_address_delivery_id = isset($this->context->cart->id_address_delivery) ? $this->context->cart->id_address_delivery : '';
			$uni_address_invoice_id = isset($this->context->cart->id_address_invoice) ? $this->context->cart->id_address_invoice : '';
			$uni_addresses = $this->context->customer->getAddresses($this->context->customer->id_lang);
			foreach ($uni_addresses as $uni_address){
				if ($uni_address['id_address'] == $uni_address_delivery_id){
					$uni_shipping_addresses = $uni_address;
				}
				if ($uni_address['id_address'] == $uni_address_invoice_id){
					$uni_billing_addresses = $uni_address;
				}
			}
			$products = $cart->getProducts(true);
			$uni_fname = isset($this->context->customer->firstname) ? $this->context->customer->firstname : '';
			$uni_lname = isset($this->context->customer->lastname) ? $this->context->customer->lastname : '';
			$uni_phone = isset($uni_shipping_addresses['phone']) ? $uni_shipping_addresses['phone'] : '';
			$uni_email = isset($this->context->customer->email) ? $this->context->customer->email : '';
			$uni_billing_address = isset($uni_billing_addresses['address1']) ? $uni_billing_addresses['address1'] : '';
			$uni_billing_city = isset($uni_billing_addresses['city']) ? $uni_billing_addresses['city'] : '';
			$uni_billing_county = isset($uni_billing_addresses['state']) ? $uni_billing_addresses['state'] : '';
			$uni_shipping_address = isset($uni_shipping_addresses['address1']) ? $uni_shipping_addresses['address1'] : '';
			$uni_shipping_city = isset($uni_shipping_addresses['city']) ? $uni_shipping_addresses['city'] : '';
			$uni_shipping_county = isset($uni_shipping_addresses['state']) ? $uni_shipping_addresses['state'] : '';
			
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

			$uni_currency_code = $this->context->currency->iso_code;
			$uni_currency_code_send = 'BGN';
			$uni_eur = (int)$paramsuni['uni_eur'];
			switch ($uni_eur) {
				case 0:
					break;
				case 1:
					$uni_currency_code_send = 'BGN';
					if ($uni_currency_code == "EUR") {
						$uni_total = number_format($uni_total * 1.95583, 2, ".", "");
					}
					break;
				case 2:
				case 3:
					$uni_currency_code_send = 'EUR';
					if ($uni_currency_code == "BGN") {
						$uni_total = number_format($uni_total / 1.95583, 2, ".", "");
					}
					break;
			}
			
			$ident = 0;
			foreach ($products as $product){
				$uni_items[$ident]['name'] = str_replace( array( "'","'" ),'',strval($product['name']) );
				$uni_items[$ident]['code'] = strval($product['id_product']);
				$uni_items[$ident]['type'] = strval($product['id_category_default']);
				$uni_items[$ident]['count'] = intval($product['quantity']);
				$uni_items[$ident]['singlePrice'] = floatval($product['price_wt']);
				switch ($uni_eur) {
					case 0:
						break;
					case 1:
						if ($uni_currency_code == "EUR") {
							$uni_items[$ident]['singlePrice'] = floatval($product['price_wt']) * 1.95583;
						}
						break;
					case 2:
					case 3:
						if ($uni_currency_code == "BGN") {
							$uni_items[$ident]['singlePrice'] = floatval($product['price_wt']) / 1.95583;
						}
						break;
				}
				$ident++;
			}
			
			$uni_add_ch = curl_init();
			curl_setopt($uni_add_ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($uni_add_ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($uni_add_ch, CURLOPT_MAXREDIRS, 2);
			curl_setopt($uni_add_ch, CURLOPT_TIMEOUT, 5);
			curl_setopt($uni_add_ch, CURLOPT_URL, $this->uni_liveurl . '/function/addorders.php?cid='.$uni_unicid);
			curl_setopt($uni_add_ch, CURLOPT_POST, 1);

			$useragent = array_key_exists('HTTP_USER_AGENT', $_SERVER) ? $_SERVER['HTTP_USER_AGENT'] : '';
			if(preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4))){
				$devices = "МОБИЛЕН ТЕЛЕФОН";
			}else{
				$devices = "НАСТОЛЕН КОМПЮТЪР";
			}

			$uni_post = [
				'orderId'      =>  $order_id,
				'orderTotal'   =>  $uni_total,
				'vnoska' => $uni_mesecna,
				'gpr' => $uni_gpr,
				'glp' => $uni_glp,
				'vnoski' => $uni_vnoski,
				'parva' => $uni_parva,
				'devices' => $devices,
				'currency' => $uni_currency_code_send,
				'customer'      =>  [
					'firstName'         => $uni_fname,
					'lastName'         => $uni_lname,
					'email'         => $uni_email,
					'phone'         => $uni_phone,
					'billingAddress'      => $uni_billing_address,
					'billingCity'          => $uni_billing_city,
					'billingCounty'        => $uni_billing_county,
					'deliveryAddress'      => $uni_shipping_address,
					'deliveryCity'          => $uni_shipping_city,
					'deliveryCounty'        => $uni_shipping_county,
				],
				'items' => $uni_items
			];

			if (intval($paramsuni['uni_testenv']) == 1){
				$uni_service = $paramsuni['uni_test_service'];
				$uni_application = $paramsuni['uni_test_application'];
			}else{
				$uni_service = $paramsuni['uni_production_service'];
				$uni_application = $paramsuni['uni_production_application'];
			}
			$uni_user = htmlspecialchars_decode($paramsuni['uni_user']);
			$uni_password = htmlspecialchars_decode($paramsuni['uni_password']);

			curl_setopt($uni_add_ch, CURLOPT_POSTFIELDS, http_build_query($uni_post));
			$response = curl_exec($uni_add_ch);
			$httpCode = curl_getinfo($uni_add_ch, CURLINFO_HTTP_CODE);
			curl_close($uni_add_ch);
			if ($response === false || $httpCode !== 200) {
				return null;
			}
			$paramsuniadd = json_decode($response, true);
			if ($paramsuniadd === null) {
				return null;
			}

			$uni_data = [
				'user' => $uni_user,
				'pass' => $uni_password,
				'orderNo' => $order_id,
				'clientFirstName' => $uni_fname,
				'clientLastName' => $uni_lname,
				'clientPhone' => $uni_phone,
				'clientEmail' => $uni_email,
				'clientDeliveryAddress' => $uni_shipping_address,
				'onlineProductCode' => $uni_kop,
				'totalPrice' => $uni_total,
				'initialPayment' => $uni_parva,
				'installmentCount' => $uni_vnoski,
				'monthlyPayment' => $uni_mesecna,
				'items' => $uni_items
			];

			// Create uni order i data base
			if ($paramsuni['uni_sertificat'] == "Yes"){
				$url_key = $this->uni_liveurl . '/calculators/key/avalon_private_key.pem';
				$curl_key = curl_init();
				curl_setopt($curl_key, CURLOPT_URL, $url_key);
				curl_setopt($curl_key, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($curl_key, CURLOPT_HEADER, false);
				$keyFileContents = curl_exec($curl_key);
				curl_close($curl_key);
				$keyFileHandle = fopen(_PS_MODULE_DIR_ . 'unipayment/keys/avalon_private_key.pem', "w") or die("Unable to open file!");
				fwrite($keyFileHandle, $keyFileContents);
				fclose($keyFileHandle);
				$keyFile = _PS_MODULE_DIR_ . 'unipayment/keys/avalon_private_key.pem';

				$url_cert = $this->uni_liveurl . '/calculators/key/avalon_cert.pem';
				$curl_cert = curl_init();
				curl_setopt($curl_cert, CURLOPT_URL, $url_cert);
				curl_setopt($curl_cert, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($curl_cert, CURLOPT_HEADER, false);
				$certFileContents = curl_exec($curl_cert);
				curl_close($curl_cert);
				$certFileHandle = fopen(_PS_MODULE_DIR_ . 'unipayment/keys/avalon_cert.pem', "w") or die("Unable to open file!");
				fwrite($certFileHandle, $certFileContents);
				fclose($certFileHandle);
				$certFile = _PS_MODULE_DIR_ . 'unipayment/keys/avalon_cert.pem';
			}
			
			if (isset($paramsuniadd['status']) && ($paramsuniadd['status'] == 'Yes') && ((int)$paramsuni['uni_proces1'] == 1)){
				$uni_api_ch = curl_init();
				if ($paramsuni['uni_sertificat'] == "Yes"){
					curl_setopt_array($uni_api_ch, array(
						CURLOPT_URL => $uni_service . "sucfOnlineSessionStart",
						// името на файл, съдържащ само личен SSL ключ в текстови формат (PEM)
						CURLOPT_SSLKEY => $keyFile,
						CURLOPT_SSLKEYPASSWD => "1234",
						// името на файл, съдържащ само клиентския сартификат в текстови формат (PEM)
						CURLOPT_SSLCERT => $certFile,
						CURLOPT_SSLCERTPASSWD => "1234",
			
						CURLOPT_SSLVERSION => 6,
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => "",
						CURLOPT_MAXREDIRS => 2,
						CURLOPT_TIMEOUT => 5,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => "POST",
						CURLOPT_POSTFIELDS =>     json_encode($uni_data),
						CURLOPT_HTTPHEADER => array(
							"Content-Type: application/json",
							"cache-control: no-cache"
						),
					));
				}else{
					curl_setopt_array($uni_api_ch, array(
						CURLOPT_URL => $uni_service . "sucfOnlineSessionStart",
						CURLOPT_SSLVERSION => 6,
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => "",
						CURLOPT_MAXREDIRS => 2,
						CURLOPT_TIMEOUT => 5,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => "POST",
						CURLOPT_POSTFIELDS =>     json_encode($uni_data),
						CURLOPT_HTTPHEADER => array(
							"Content-Type: application/json",
							"cache-control: no-cache"
						),
					));
				}
		
				$responseapi = curl_exec($uni_api_ch);
				$err = curl_error($uni_api_ch);
				curl_close($uni_api_ch);
				
				$api_obj = json_decode($responseapi);
				$uni_api = 0;
				if (!empty($api_obj->sucfOnlineSessionID)){
					$uni_api = $api_obj->sucfOnlineSessionID;
				}
				
				$uni_debug = (int)Configuration::get('unipayment_debug');
				if ($uni_debug == 1) {
					$uniDebugFile = fopen(_PS_MODULE_DIR_ . "unipayment/keys/uni_debug.json", "w") or die("Unable to open file!");
					fwrite($uniDebugFile, "err: " . $err . PHP_EOL);
					fwrite($uniDebugFile, "response: " . $responseapi . PHP_EOL);
					fwrite($uniDebugFile, "request: " . json_encode($uni_data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
					fwrite($uniDebugFile, PHP_EOL . "##########");
					fclose($uniDebugFile);
				}
			}

			if (intval($paramsuni['uni_proces2']) == 1) {
				$result = '<span class="uni_result">Резултат от заявката.</span><br /><br />';
				$result .= '<span class="uni_subresult">Заявката е изпратена успешно.</span><br /><br />';
				$result .= 'Заявка за лизинг с UNI Credit.<br /><br />';
				$result .= 'Поръчка №: ' . $order_id . '<br />';
				$result .= 'Име: ' . $uni_fname_get . '<br />';
				$result .= 'Фамилия: ' . $uni_lname_get . '<br />';
				$result .= 'ЕГН: ' . $uni_egn_get . '<br />';
				$result .= 'Телефон: ' . $uni_phone_get . '<br />';
				$result .= 'Втори телефон: ' . $uni_phone2_get . '<br />';
				$result .= 'E-Mail: ' . $uni_email_get . '<br />';
				$result .= 'Адрес за доставка: ' . $uni_shipping_address . '<br />';
				$result .= 'KOP: ' . $uni_kop . '<br />';
				$result .= 'Коментар: ' . $uni_description_get . '<br />';
				foreach ($uni_items as $item) {
					$itemSinglePrice = $item['singlePrice'];
					switch ($uni_eur) {
						case 0:
							break;
						case 1:
							if ($uni_currency_code == "EUR") {
								$itemSinglePrice = number_format((float)$itemSinglePrice * 1.95583, 2, ".", "");
							}
							break;
						case 2:
						case 3:
							if ($uni_currency_code == "BGN") {
								$itemSinglePrice = number_format((float)$itemSinglePrice / 1.95583, 2, ".", "");
							}
							break;
					}
					$result .= 'Продукт ИД: ' . $item['code'] . ' , Продукт: ' . $item['name'] . ' , Кол.: ' .  $item['count'] . ' , Ед. цена: ' . $itemSinglePrice . '<br />';
				}

				$uni_obshta = number_format(floatval($uni_vnoski) * floatval($uni_mesecna), 2, ".", "");
				$uni_total_second = 0;
				$uni_mesecna_second = 0;
				$uni_obshta_second = 0;
				$uni_sign = 'лева';
				$uni_sign_second = 'евро';
				switch ($uni_eur) {
					case 0:
						$uni_total_second = 0;
						$uni_mesecna_second = 0;
						$uni_obshta_second = 0;
						$uni_sign = 'лева';
						$uni_sign_second = 'евро';
						break;
					case 1:
						$uni_total_second = number_format($uni_total / 1.95583, 2, ".", "");
						$uni_mesecna_second = number_format($uni_mesecna / 1.95583, 2, ".", "");
						$uni_obshta_second = number_format($uni_obshta / 1.95583, 2, ".", "");
						$uni_sign = 'лева';
						$uni_sign_second = 'евро';
						break;
					case 2:
						$uni_total_second = number_format($uni_total * 1.95583, 2, ".", "");
						$uni_mesecna_second = number_format($uni_mesecna * 1.95583, 2, ".", "");
						$uni_obshta_second = number_format($uni_obshta * 1.95583, 2, ".", "");
						$uni_sign = 'евро';
						$uni_sign_second = 'лева';
						break;
					case 3:
						$uni_total_second = 0;
						$uni_mesecna_second = 0;
						$uni_obshta_second = 0;
						$uni_sign = 'евро';
						$uni_sign_second = 'лева';
						break;
				}
				
				if ($uni_total_second == 0){
					$result .= 'Цена на стоките ('.$uni_sign.'): ' . $uni_total . '<br />';
				}else{
					$result .= 'Цена на стоките ('.$uni_sign.'/'.$uni_sign_second.'): ' . $uni_total . ' / ' . $uni_total_second . '<br />';
				}
				$result .= 'Първоначална вноска ('.$uni_sign.'): ' . $uni_parva . '<br />';
				$result .= 'Брой погасителни вноски: ' . $uni_vnoski . '<br />';
				if ($uni_mesecna_second == 0){
					$result .= 'Месечна вноска ('.$uni_sign.'): ' . $uni_mesecna . '<br />';
				}else{
					$result .= 'Месечна вноска ('.$uni_sign.'/'.$uni_sign_second.'): ' . $uni_mesecna . ' / ' . $uni_mesecna_second . '<br />';
				}
				$result .= 'ГПР (%): ' . $uni_gpr . '<br />';
				if ($uni_obshta_second == 0){
					$result .= 'Обща дължима сума от потребителя ('.$uni_sign.'): ' . $uni_obshta . '<br />';
				}else{
					$result .= 'Обща дължима сума от потребителя ('.$uni_sign.'/'.$uni_sign_second.'): ' . $uni_obshta . ' / ' . $uni_obshta_second . '<br />';
				}
				$result .= '<strong>Очаквайте контакт за потвърждаване на направената от Вас заявка.</strong><br />';
				$result .= 'Можете да продължите с разглеждането на нашия магазин.';
	
				$toEmail = strval(Configuration::get('PS_SHOP_EMAIL'));
				$toName = strval(Configuration::get('PS_SHOP_NAME'));
				$toEmailAdminConfig = $paramsuni['uni_email'];
				$toml = $toEmail . ", " . $uni_email_get . ", " . $toEmailAdminConfig;
				$subject = mb_encode_mimeheader("Заявка за лизинг с UNI Credit.","UTF-8");
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
				$headers .= 'To: ' . mb_encode_mimeheader($toName,"UTF-8") . ' ' . $toEmail . "\r\n";
				$headers .= 'From: ' . mb_encode_mimeheader("Клиент за UNI Credit","UTF-8") . ' <' . $toEmail . '>' . "\r\n";
				mail($toml, $subject, $result, $headers);
			}

			$uni_proces1 = intval($paramsuni['uni_proces1']);
			$uni_proces2 = intval($paramsuni['uni_proces2']);

			$uni_result_64 = base64_encode($result);
		}

		Tools::redirect($order_conf_link.$url_separator.'controller=order-confirmation&id_cart='.$cart->id.'&id_module='.$this->module->id.'&id_order='.$this->module->currentOrder.'&key='.$customer->secure_key.'&uni_proces1='.$uni_proces1.'&uni_application='.$uni_application.'&uni_api='.$uni_api.'&uni_proces2='.$uni_proces2.'&uniresult='.urlencode($uni_result_64));
	}
}
