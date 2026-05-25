<?php
if (!defined('UNI_FINANCIAL_PRECISION')) define('UNI_FINANCIAL_PRECISION', 1.0e-08);
if (!defined('UNI_FINANCIAL_MAX_ITERATIONS')) define('UNI_FINANCIAL_MAX_ITERATIONS', 128);

class UnipaymentCalculateuniModuleFrontController extends ModuleFrontController
{
    public $result = array();
    
    public function initContent()
    {
        $this->ajax = true;
        
        if (null !== Tools::getValue('uni_promo')) {
            $uni_promo = Tools::getValue('uni_promo');
        } else {
            $uni_promo = '';
        }
        if (null !== Tools::getValue('uni_promo_data')) {
            $uni_promo_data = Tools::getValue('uni_promo_data');
        } else {
            $uni_promo_data = '';
        }
        if (null !== Tools::getValue('uni_promo_meseci_znak')) {
            $uni_promo_meseci_znak = Tools::getValue('uni_promo_meseci_znak');
        } else {
            $uni_promo_meseci_znak = '';
        }
        if (null !== Tools::getValue('uni_promo_meseci')) {
            $uni_promo_meseci = Tools::getValue('uni_promo_meseci');
        } else {
            $uni_promo_meseci = '';
        }
        if (null !== Tools::getValue('uni_promo_price')) {
            $uni_promo_price = Tools::getValue('uni_promo_price');
        } else {
            $uni_promo_price = '';
        }
        if (null !== Tools::getValue('uni_product_cat_id')) {
            $uni_product_cat_id = Tools::getValue('uni_product_cat_id');
        } else {
            $uni_product_cat_id = '';
        }
        if (null !== Tools::getValue('uni_meseci')) {
            $uni_meseci = Tools::getValue('uni_meseci');
        } else {
            $uni_meseci = '';
        }
        if (null !== Tools::getValue('uni_total_price')) {
            $uni_total_price = Tools::getValue('uni_total_price');
        } else {
            $uni_total_price = '';
        }
        if (null !== Tools::getValue('uni_service')) {
            $uni_service = Tools::getValue('uni_service');
        } else {
            $uni_service = '';
        }
        if (null !== Tools::getValue('uni_parva')) {
            $uni_parva = Tools::getValue('uni_parva');
        } else {
            $uni_parva = '';
        }
        if (null !== Tools::getValue('uni_user')) {
            $uni_user = htmlspecialchars_decode(Tools::getValue('uni_user'));
        } else {
            $uni_user = '';
        }
        if (null !== Tools::getValue('uni_password')) {
            $uni_password = htmlspecialchars_decode(Tools::getValue('uni_password'));
        } else {
            $uni_password = '';
        }
        if (null !== Tools::getValue('uni_sertificat')) {
            $uni_sertificat = Tools::getValue('uni_sertificat');
        } else {
            $uni_sertificat = '';
        }
        if (null !== Tools::getValue('uni_liveurl')) {
            $uni_liveurl = Tools::getValue('uni_liveurl');
        } else {
            $uni_liveurl = '';
        }
        if (null !== Tools::getValue('uni_eur')) {
            $uni_eur = Tools::getValue('uni_eur');
        } else {
            $uni_eur = 0;
        }
        
        if (file_exists(_PS_MODULE_DIR_ . 'unipayment/keys/kop.json')) {
            $kopdata = file_get_contents(_PS_MODULE_DIR_ . 'unipayment/keys/kop.json');
            $uni_categories_kop_file = json_decode($kopdata, true);
            $uni_key = array_search($uni_product_cat_id, array_column($uni_categories_kop_file, 'category_id'));
            // Get KOP promo
            $curr_date = date("Y-m-d H:i");
            $date_to = date("Y-m-d H:i", strtotime($uni_promo_data));
            if ($curr_date <= $date_to){
                $udata = true;
            }else{
                $udata = false;
            }

            if (($uni_promo == "Yes") && ($udata)){
                if ($uni_promo_meseci_znak == "eq"){
                    $uni_promo_meseci_arr = explode(",", $uni_promo_meseci);
                    if ((floatval($uni_total_price) >= floatval($uni_promo_price)) && is_array($uni_promo_meseci_arr) && in_array($uni_meseci, $uni_promo_meseci_arr)){
                        $uni_kop = $uni_categories_kop_file[$uni_key]['promo'];
                        if (empty($uni_categories_kop_file[$uni_key]['promo'])){
                            $uni_kop = $uni_categories_kop_file[$uni_key]['kop'];
                        }
                    }else{
                        $uni_kop = $uni_categories_kop_file[$uni_key]['kop'];
                    }
                }else{
                    $uni_promo_meseci_arr = explode(",", $uni_promo_meseci);
                    if ((floatval($uni_total_price) >= floatval($uni_promo_price)) && is_array($uni_promo_meseci_arr) && (intval($uni_meseci) >= intval($uni_promo_meseci_arr[0]))){
                        $uni_kop = $uni_categories_kop_file[$uni_key]['promo'];
                        if (empty($uni_categories_kop_file[$uni_key]['promo'])){
                            $uni_kop = $uni_categories_kop_file[$uni_key]['kop'];
                        }
                    }else{
                        $uni_kop = $uni_categories_kop_file[$uni_key]['kop'];
                    }
                }
            }else{
                $uni_kop = $uni_categories_kop_file[$uni_key]['kop'];
            }    
        }else{
            $uni_kop = '';
        }
        
        // get KIMB
        if ($uni_sertificat == "Yes"){
            $url_key = $uni_liveurl . '/calculators/key/avalon_private_key.pem';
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
            $url_cert = $uni_liveurl . '/calculators/key/avalon_cert.pem';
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
        $uni_kimb = curl_init();
        if ($uni_sertificat == "Yes"){
        curl_setopt_array($uni_kimb, array(
            CURLOPT_URL => $uni_service . "getCoeff",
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
            CURLOPT_POSTFIELDS =>     "user=" . $uni_user . 
                                    "&pass=" . $uni_password . 
                                    "&onlineProductCode=" . $uni_kop . 
                                    "&installmentCount=" . $uni_meseci,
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
            CURLOPT_MAXREDIRS => 2,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>     "user=" . $uni_user . 
                                    "&pass=" . $uni_password . 
                                    "&onlineProductCode=" . $uni_kop . 
                                    "&installmentCount=" . $uni_meseci,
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
        $glp = 0;
        if (!empty($kimb_obj->coeffList)){
            if (!empty($kimb_obj->coeffList[0])){
                $kimb = floatval($kimb_obj->coeffList[0]->coeff);
                $glp = number_format(floatval($kimb_obj->coeffList[0]->interestPercent), 2, ".", "");
            }
        }
        $uni_obshto = number_format(floatval($uni_total_price) - floatval($uni_parva), 2, ".", "");
        $uni_mesecna = number_format(floatval($uni_obshto) * $kimb, 2, ".", "");
        $uni_obshtozaplashtane = number_format(floatval($uni_mesecna) * intval($uni_meseci), 2, ".", "");
        $uni_gprm = (($this->RATE(intval($uni_meseci), -1 * (floatval($uni_mesecna)), floatval($uni_obshto))* intval($uni_meseci))) / (intval($uni_meseci) / 12);
        $uni_gpr = abs((pow(1 + (float)$uni_gprm / 12, 12) - 1) * 100);
        $uni_gpr = round($uni_gpr, 2);
        $uni_gpr = ($uni_gpr <= 0.1) ? 0.00 : $uni_gpr;
        $uni_gpr_display = number_format($uni_gpr, 2, '.', '');

        $uni_obshto_second = 0;
        $uni_mesecna_second = 0;
        $uni_obshtozaplashtane_second = 0;
        switch ($uni_eur) {
            case 0:
                $uni_obshto_second = 0;
                $uni_mesecna_second = 0;
                $uni_obshtozaplashtane_second = 0;
                break;
            case 1:
                $uni_obshto_second = number_format($uni_obshto / 1.95583, 2, ".", "");
                $uni_mesecna_second = number_format($uni_mesecna / 1.95583, 2, ".", "");
                $uni_obshtozaplashtane_second = number_format($uni_obshtozaplashtane / 1.95583, 2, ".", "");
                break;
            case 2:
                $uni_obshto_second = number_format($uni_obshto * 1.95583, 2, ".", "");
                $uni_mesecna_second = number_format($uni_mesecna * 1.95583, 2, ".", "");
                $uni_obshtozaplashtane_second = number_format($uni_obshtozaplashtane * 1.95583, 2, ".", "");
                break;
            case 3:
                $uni_obshto_second = 0;
                $uni_mesecna_second = 0;
                $uni_obshtozaplashtane_second = 0;
                break;
        }
        
        $this->result['success'] = 'success';
        $this->result['uni_mesecna'] = $uni_mesecna;
        $this->result['uni_mesecna_second'] = $uni_mesecna_second;
        $this->result['uni_glp'] = $glp;
        $this->result['uni_obshto'] = $uni_obshto;
        $this->result['uni_obshto_second'] = $uni_obshto_second;
        $this->result['uni_obshtozaplashtane'] = $uni_obshtozaplashtane;
        $this->result['uni_obshtozaplashtane_second'] = $uni_obshtozaplashtane_second;
        $this->result['uni_gpr'] = $uni_gpr_display;
        $this->result['uni_kop'] = $uni_kop;
        
        parent::initContent();
    }
    
    public function RATE($nper, $pmt, $pv, $fv = 0.0, $type = 0, $guess = 0.1) {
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
    
    public function displayAjax()
    {
        die(Tools::jsonEncode(array('result' => $this->result)));
    }
}