<?php
class UnipaymentCreatekopModuleFrontController extends ModuleFrontController
{
	public $result = null;
	
	public function initContent()
	{
		$this->ajax = true;
		
		if (null !== Tools::getValue('uni_categories_kop')) {
			$uni_categories_kop = Tools::getValue('uni_categories_kop');
		} else {
			$uni_categories_kop = '';
		}
		
		$jsondata = json_encode($uni_categories_kop, JSON_PRETTY_PRINT);
		if(file_put_contents(_PS_MODULE_DIR_.'unipayment/keys/kop.json', $jsondata)) {
			$this->result = 'success';
		} else {
			$this->result = 'unsuccess';
		}
		
		parent::initContent();
	}
	
	public function displayAjax()
	{
		die(Tools::jsonEncode(array('result' => $this->result)));
	}
}