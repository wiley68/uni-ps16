<?php
class UnipaymentRefreshcacheModuleFrontController extends ModuleFrontController
{
	public $result = null;

	public function initContent()
	{
		$this->ajax = true;

		$cid = Tools::getValue('cid');

		if ($cid) {
			$this->module->getCachedUniParams($cid, true);
			$this->module->getCachedUniCalculation($cid, 'pc', true);
			$this->module->getCachedUniCalculation($cid, 'mobile', true);
			$jsondata = $this->module->getKopData(true);
			$file_path = _PS_MODULE_DIR_ . 'unipayment/keys/kop.json';
			file_put_contents($file_path, json_encode($jsondata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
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