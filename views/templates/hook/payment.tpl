{*
    * @File: payment.tpl
    * @Author: Ilko Ivanov
    * @Author e-mail: ilko.iv@gmail.com
    * @Publisher: Avalon Ltd
    * @Publisher e-mail: home@avalonbg.com
    * @Owner: Avalon Ltd
    * @Version: 1.3.0
*}
<p class="payment_module">
    <a href="{$link->getModuleLink('unipayment', 'payment')|escape:'html'}" class="cash" title="{l s='UNI Credit покупки на Кредит' mod='unipayment'}" rel="nofollow">
        {l s='UNI Credit покупки на Кредит' mod='unipayment'}
        <br style="clear:both;" />
    </a>
</p>