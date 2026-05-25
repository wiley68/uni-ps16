{*
    * @File: payment_return.tpl
    * @Author: Ilko Ivanov
    * @Author e-mail: ilko.iv@gmail.com
    * @Publisher: Avalon Ltd
    * @Publisher e-mail: home@avalonbg.com
    * @Owner: Avalon Ltd
    * @Version: 1.3.0
*}
{if $uni_status eq 'ok'}
<p>Вашата поръчка е завършена.</p>
{else}
    <p class="warning">
        Има някакъв проблем с Вашата поръчка. Ако смятате че това е така, можете да се свържете 
        <a href="{$link->getPageLink('contact', true)|escape:'html'}"> с нашата поддръжка.</a>.
    </p>
{/if}
<style>
#uniloaderpanel {
    display: none;
    position: fixed;
    top:calc(100% / 2);
    left:calc(100% / 2 - 200px);
    background: white;
    z-index:999;
    border: 2px solid #f3f3f3;
    width: 400px;
    height: 90px;
}
#uniloader {
    position: absolute; 
    top:10px;
    left:10px;
    border: 16px solid #f3f3f3;
    border-radius: 50%;
    border-top: 16px solid #f07524;
    width: 70px;
    height: 70px;
    -webkit-animation: spin 2s linear infinite; /* Safari */
    animation: spin 2s linear infinite;
}
#uniloadertext {
    position: absolute; 
    top: 0px;
    left: 90px;
    padding:10px;
    width: 100% - 90px;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
    color: #f07524;
}
#uniloaderimg {
    position: absolute; 
    top:45px;
    width: 100%;
    text-align: center;
}
/* Safari */
@-webkit-keyframes spin {
    0% { -webkit-transform: rotate(0deg); }
    100% { -webkit-transform: rotate(360deg); }
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
{if $uni_proces2 eq 1}
{$result|base64_decode|unescape:'allhtml'}
{/if}
{if $uni_proces1 eq 1}
<div id="uniloaderpanel">
<div id="uniloader"></div>
<div id="uniloadertext">{$uni_pause_txt}</div>
<div id="uniloaderimg"><img src="{$uni_logo}" alt="УНИ Кредит" /></div>
</div>
<script>
var uniloaderpanel = document.getElementById("uniloaderpanel");
uniloaderpanel.style.display = "block";
window.location.href = '{$uni_application}/{$uni_api}';
</script>
{/if}