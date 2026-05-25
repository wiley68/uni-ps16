<?php
class UnipaymentGetproductModuleFrontController extends ModuleFrontController
{
    public $result = null;
    
    public function initContent()
    {
        $this->ajax = true;
        $json = array();
        $json['success'] = 'unsuccess';
        
        if (null !== Tools::getValue('uni_vnoski')) {
            $uni_vnoski = Tools::getValue('uni_vnoski');
        } else {
            $uni_vnoski = 12;
        }
        if (null !== Tools::getValue('uni_price')) {
            $uni_price = Tools::getValue('uni_price');
        } else {
            $uni_price = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_3')) {
            $uni_param_kimb_3 = Tools::getValue('uni_param_kimb_3');
        } else {
            $uni_param_kimb_3 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_4')) {
            $uni_param_kimb_4 = Tools::getValue('uni_param_kimb_4');
        } else {
            $uni_param_kimb_4 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_5')) {
            $uni_param_kimb_5 = Tools::getValue('uni_param_kimb_5');
        } else {
            $uni_param_kimb_5 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_6')) {
            $uni_param_kimb_6 = Tools::getValue('uni_param_kimb_6');
        } else {
            $uni_param_kimb_6 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_9')) {
            $uni_param_kimb_9 = Tools::getValue('uni_param_kimb_9');
        } else {
            $uni_param_kimb_9 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_10')) {
            $uni_param_kimb_10 = Tools::getValue('uni_param_kimb_10');
        } else {
            $uni_param_kimb_10 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_12')) {
            $uni_param_kimb_12 = Tools::getValue('uni_param_kimb_12');
        } else {
            $uni_param_kimb_12 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_18')) {
            $uni_param_kimb_18 = Tools::getValue('uni_param_kimb_18');
        } else {
            $uni_param_kimb_18 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_24')) {
            $uni_param_kimb_24 = Tools::getValue('uni_param_kimb_24');
        } else {
            $uni_param_kimb_24 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_30')) {
            $uni_param_kimb_30 = Tools::getValue('uni_param_kimb_30');
        } else {
            $uni_param_kimb_30 = 0;
        }
        if (null !== Tools::getValue('uni_param_kimb_36')) {
            $uni_param_kimb_36 = Tools::getValue('uni_param_kimb_36');
        } else {
            $uni_param_kimb_36 = 0;
        }
        
        $json['uni_mesecna_3'] = number_format($uni_price * floatval($uni_param_kimb_3), 2, ".", "");
        $uni_gprm_3 = (($this->UNI_RATE(3, -1 * (floatval($json['uni_mesecna_3'])), floatval($uni_price))* 3)) / (3 / 12);
        $json['uni_gpr_3'] = abs(number_format((pow((1 + floatval($uni_gprm_3) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_4'] = number_format($uni_price * floatval($uni_param_kimb_4), 2, ".", "");
        $uni_gprm_4 = (($this->UNI_RATE(4, -1 * (floatval($json['uni_mesecna_4'])), floatval($uni_price))* 4)) / (4 / 12);
        $json['uni_gpr_4'] = abs(number_format((pow((1 + floatval($uni_gprm_4) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_5'] = number_format($uni_price * floatval($uni_param_kimb_5), 2, ".", "");
        $uni_gprm_5 = (($this->UNI_RATE(5, -1 * (floatval($json['uni_mesecna_5'])), floatval($uni_price))* 5)) / (5 / 12);
        $json['uni_gpr_5'] = abs(number_format((pow((1 + floatval($uni_gprm_5) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_6'] = number_format($uni_price * floatval($uni_param_kimb_6), 2, ".", "");
        $uni_gprm_6 = (($this->UNI_RATE(6, -1 * (floatval($json['uni_mesecna_6'])), floatval($uni_price))* 6)) / (6 / 12);
        $json['uni_gpr_6'] = abs(number_format((pow((1 + floatval($uni_gprm_6) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_9'] = number_format($uni_price * floatval($uni_param_kimb_9), 2, ".", "");
        $uni_gprm_9 = (($this->UNI_RATE(9, -1 * (floatval($json['uni_mesecna_9'])), floatval($uni_price))* 9)) / (9 / 12);
        $json['uni_gpr_9'] = abs(number_format((pow((1 + floatval($uni_gprm_9) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_10'] = number_format($uni_price * floatval($uni_param_kimb_10), 2, ".", "");
        $uni_gprm_10 = (($this->UNI_RATE(10, -1 * (floatval($json['uni_mesecna_10'])), floatval($uni_price))* 10)) / (10 / 12);
        $json['uni_gpr_10'] = abs(number_format((pow((1 + floatval($uni_gprm_10) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_12'] = number_format($uni_price * floatval($uni_param_kimb_12), 2, ".", "");
        $uni_gprm_12 = (($this->UNI_RATE(12, -1 * (floatval($json['uni_mesecna_12'])), floatval($uni_price))* 12)) / (12 / 12);
        $json['uni_gpr_12'] = abs(number_format((pow((1 + floatval($uni_gprm_12) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_18'] = number_format($uni_price * floatval($uni_param_kimb_18), 2, ".", "");
        $uni_gprm_18 = (($this->UNI_RATE(18, -1 * (floatval($json['uni_mesecna_18'])), floatval($uni_price))* 18)) / (18 / 12);
        $json['uni_gpr_18'] = abs(number_format((pow((1 + floatval($uni_gprm_18) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_24'] = number_format($uni_price * floatval($uni_param_kimb_24), 2, ".", "");
        $uni_gprm_24 = (($this->UNI_RATE(24, -1 * (floatval($json['uni_mesecna_24'])), floatval($uni_price))* 24)) / (24 / 12);
        $json['uni_gpr_24'] = abs(number_format((pow((1 + floatval($uni_gprm_24) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_30'] = number_format($uni_price * floatval($uni_param_kimb_30), 2, ".", "");
        $uni_gprm_30 = (($this->UNI_RATE(30, -1 * (floatval($json['uni_mesecna_30'])), floatval($uni_price))* 30)) / (30 / 12);
        $json['uni_gpr_30'] = abs(number_format((pow((1 + floatval($uni_gprm_30) / 12), 12) -1) * 100, 2, ".", ""));
        $json['uni_mesecna_36'] = number_format($uni_price * floatval($uni_param_kimb_36), 2, ".", "");
        $uni_gprm_36 = (($this->UNI_RATE(36, -1 * (floatval($json['uni_mesecna_36'])), floatval($uni_price))* 36)) / (36 / 12);
        $json['uni_gpr_36'] = abs(number_format((pow((1 + floatval($uni_gprm_36) / 12), 12) -1) * 100, 2, ".", ""));
        
        $json['success'] = 'success';
        $this->result = $json;
        
        parent::initContent();
    }
    
    public function UNI_RATE($nper, $pmt, $pv, $fv = 0.0, $type = 0, $guess = 0.1) {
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
        die(Tools::jsonEncode($this->result));
    }
}