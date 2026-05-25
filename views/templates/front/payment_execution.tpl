{*
    * @File: payment_execution.tpl
    * @Author: Ilko Ivanov
    * @Author e-mail: ilko.iv@gmail.com
    * @Publisher: Avalon Ltd
    * @Publisher e-mail: home@avalonbg.com
    * @Owner: Avalon Ltd
    * @Version: 1.3.0
*}
{capture name=path}
    <a href="{$link->getPageLink('order', true, NULL, "step=3")|escape:'html':'UTF-8'}" title="{l s='Обратно към методи на плащане' mod='unipayment'}">{l s='Методи на плащане' mod='unipayment'}</a><span class="navigation-pipe">{$navigationPipe}</span>{l s='Плащане на кредит с УНИ Кредит' mod='unipayment'}
{/capture}
{* {include file="$tpl_dir./breadcrumb.tpl"} *}
{assign var='current_step' value='payment'}
{include file="$tpl_dir./order-steps.tpl"}
{if $uni_nbProducts <= 0}
    <p class="warning">{l s='Вашата кошница е празна ' mod='unipayment'}</p>
{else}
<h3>{l s='Плащане на кредит с УНИ Кредит' mod='unipayment'}</h3>
<form action="{$link->getModuleLink('unipayment', 'validation', [], true)|escape:'html'}" method="post">
    <p>
        <img src="{$uni_this_path_bw}css/uni_logo.jpg" alt="{l s='Плащане на кредит с УНИ Кредит' mod='unipayment'}" style="float:left; margin: 0px 10px 5px 0px;" />
    </p>
    <!--  Add UNI Credit -->
    <style>
        .uni_title{
            background:#F5F5F5 !important;
            padding: 8px 15px 8px 15px !important;
            color:#D20210 !important;
            font-size:14px !important;
        }
        .uni_table{
            width:100% !important;
            font-size:14px !important;
            padding:0px !important;
            margin:0px !important;
        }
        .uni_row_title{
            font-size:14px !important;
            width:60% !important;
            padding:2px !important;
            background:transparent !important;
        }
        .uni_row_input{
            width:40% !important;
            padding:2px !important;
            background:transparent !important;
        }
        .uni_input{
            font-size:14px !important;
            width:100% !important;
            border: 1px solid #696969 !important;
            padding:0px !important;
            margin:0px !important;
            max-height:22px !important;
        }
        .passive{
            background:#F5F5F5 !important;
        }
        .uni_btn_pre{
            cursor:pointer !important;
            text-align:center !important;
            border: 1px solid #708090 !important;
            background: #D20210 !important;
            color:white;width:100px !important;
        }
        .uni_hr{
            border-top:0px solid white !important;
            border-right:0px solid white !important;
            border-bottom:1px solid #DCDCDC !important;
            border-left:0px solid white !important;
        }
        .uni_text_cc{
            text-align:right !important;
            font-size:11px !important;
        }
    </style>
    <br /><br /><br />
    <!--  Show panel -->
    <input type="hidden" name="uni_liveurl" id="uni_liveurl" value="{$uni_liveurl}" />
    <input type="hidden" name="uni_unicid" id="uni_unicid" value="{$uni_unicid}" />
    <input type="hidden" name="uni_kop" id="uni_kop" value="{$uni_kop}" />
    <input type="hidden" name="uni_eur" id="uni_eur" value="{$uni_eur}" />
    <div id="uni-checkout-container">
        {if $uni_proces1 eq 1}
        <div class="uni_title">Можете да изберете 'Срок за кредита', предпочитаната от Вас 'Месечна вноска', както и при желание 'Първоначална вноска'. След което да потвърдите избора си. Ще бъдете прехвърлени към страницата на UNI Credit за довършване на покупката си на кредит.</div>
        {else}
        <div class="uni_title">Можете да изберете 'Срок за кредита', предпочитаната от Вас 'Месечна вноска', както и при желание 'Първоначална вноска'. Въвеждате необходимите лични данни. Съгласявате се с условията за използването им. След което можете да потвърдите избора си. Сътрудник от UNI Credit ще се свърже с Вас за завършване на процедурата.</div>
        {/if}
        <div style="padding-bottom:5px;"></div>
        <table class="uni_table">
            <tr>
                <td class="uni_row_title">
                    {if $uni_eur == 0 || $uni_eur == 3}
                        Цена на продукта /{$uni_sign}/
                    {else}
                        Цена на продукта /{$uni_sign}({$uni_sign_second})/
                    {/if}
                </td>
                <td class="uni_row_input">
                    <input type="hidden" id="uni_price" value="{$uni_total}" />
                    {if $uni_eur == 0 || $uni_eur == 3}
                        <input type="text" class="uni_input passive" readonly="readonly" value="{$uni_total|number_format:2:'.':''}">
                    {else}
                        <input type="text" class="uni_input passive" readonly="readonly" value="{$uni_total|number_format:2:'.':''} ({$uni_price_second})">
                    {/if}
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    Срок на кредита /месеца/
                </td>
                <td class="uni_row_input">
                    <select name="uni_pogasitelni_vnoski" id="uni_pogasitelni_vnoski" class="uni_input" >
                        {if $uni_meseci_3}
                        <option value="3" {if $uni_shema_current eq 3} selected{/if}>3 месеца</option>
                        {/if}
                        {if $uni_meseci_4}
                        <option value="4" {if $uni_shema_current eq 4} selected{/if}>4 месеца</option>
                        {/if}
                        {if $uni_meseci_5}
                        <option value="5" {if $uni_shema_current eq 5} selected{/if}>5 месеца</option>
                        {/if}
                        {if $uni_meseci_6}
                        <option value="6" {if $uni_shema_current eq 6} selected{/if}>6 месеца</option>
                        {/if}
                        {if $uni_meseci_9}
                        <option value="9" {if $uni_shema_current eq 9} selected{/if}>9 месеца</option>
                        {/if}
                        {if $uni_meseci_10}
                        <option value="10" {if $uni_shema_current eq 10} selected{/if}>10 месеца</option>
                        {/if}
                        {if $uni_meseci_12}
                        <option value="12" {if $uni_shema_current eq 12} selected{/if}>12 месеца</option>
                        {/if}
                        {if $uni_meseci_15}
                        <option value="15" {if $uni_shema_current eq 15} selected{/if}>15 месеца</option>
                        {/if}
                        {if $uni_meseci_18}
                        <option value="18" {if $uni_shema_current eq 18} selected{/if}>18 месеца</option>
                        {/if}
                        {if $uni_meseci_24}
                        <option value="24" {if $uni_shema_current eq 24} selected{/if}>24 месеца</option>
                        {/if}
                        {if $uni_meseci_30}
                        <option value="30" {if $uni_shema_current eq 30} selected{/if}>30 месеца</option>
                        {/if}
                        {if $uni_meseci_36}
                        <option value="36" {if $uni_shema_current eq 36} selected{/if}>36 месеца</option>
                        {/if}
                    </select>
                </td>
            </tr>
            {if $uni_first_vnoska eq 'Yes'}
            <tr>
                <td class="uni_row_title">
                    <table style="width:100%;padding:0px;margin:0px;">
                        <tr>
                            <td class="uni_row">
                                <input type="checkbox" id="uni_parva_chec" title="Ако искате да използвате полето за Първоначална Вноска, моля отбележете тази отметка!">
                            </td>
                            <td class="uni_row">
                                Първоначална вноска към търговеца /{$uni_sign}/
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="uni_row_input">
                    <input class="uni_input" type="text" readonly="readonly" name="uni_parva" id="uni_parva" value="0.00">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">&nbsp;</td>
                <td class="uni_row_input">
                    <div type="button" class="uni_btn_pre" id="uni_parva_button">Преизчисли</div>
                </td>
            </tr>
            {else}
            <input type="hidden" id="uni_parva_chec" value="0">
            <input type="hidden" name="uni_parva" id="uni_parva" value="0.00">
            {/if}
            <tr>
                <td class="uni_row_title">
                    {if $uni_eur == 0 || $uni_eur == 3}
                        Общ размер на кредита /{$uni_sign}/
                    {else}
                        Общ размер на кредита /{$uni_sign}({$uni_sign_second})/
                    {/if}
                </td>
                <td class="uni_row_input">
                    <input type="hidden" name="uni_obshto" id="uni_obshto">
                    <input class="uni_input passive" type="text" name="uni_obshto_second" id="uni_obshto_second" readonly="readonly">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    {if $uni_eur == 0 || $uni_eur == 3}
                        Месечна вноска /{$uni_sign}/
                    {else}
                        Месечна вноска /{$uni_sign}({$uni_sign_second})/
                    {/if}
                </td>
                <td class="uni_row_input">
                    <input type="hidden" name="uni_mesecna" id="uni_mesecna">
                    <input class="uni_input passive" type="text" name="uni_mesecna_second" id="uni_mesecna_second" readonly="readonly" value="" >
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    {if $uni_eur == 0 || $uni_eur == 3}
                        Обща дължима сума /{$uni_sign}/
                    {else}
                        Обща дължима сума /{$uni_sign}({$uni_sign_second})/
                    {/if}
                </td>
                <td class="uni_row_input">
                    <input type="hidden" name="uni_obshtozaplashtane" id="uni_obshtozaplashtane">
                    <input class="uni_input passive" type="text" name="uni_obshtozaplashtane_second" id="uni_obshtozaplashtane_second" readonly="readonly">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    ГЛП /%/
                </td>
                <td class="uni_row_input">
                    <input class="uni_input passive" type="text" name="uni_glp" id="uni_glp" readonly="readonly" />
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    ГПР /%/
                </td>
                <td class="uni_row_input">
                    <input class="uni_input passive" type="text" name="uni_gpr" id="uni_gpr" readonly="readonly" />
                </td>
            </tr>
        </table>
        {if $uni_proces2 eq 1}
        <div class="uni_hr">&nbsp;</div>
        <table class="uni_table">
            <tr>
                <td class="uni_row_title">
                    Име
                </td>
                <td class="uni_row_input">
                    <input id="uni_firstname" name="uni_fname" required type="text" class="uni_input" value="{$uni_firstname}">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    Фамилия
                </td>
                <td class="uni_row_input">
                    <input id="uni_lastname" name="uni_lname" required type="text" class="uni_input" value="{$uni_lastname}">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    ЕГН
                </td>
                <td class="uni_row_input">
                    <input id="uni_egn" name="uni_egn" required type="text" class="uni_input">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    Телефон
                </td>
                <td class="uni_row_input">
                    <input id="uni_phone" name="uni_phone" required type="text" class="uni_input" value="{$uni_phone}">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    Дпълнителен Телефон
                </td>
                <td class="uni_row_input">
                    <input id="uni_phone2" name="uni_phone2" type="text" class="uni_input">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    E-Mail
                </td>
                <td class="uni_row_input">
                    <input id="uni_email" name="uni_email" required type="text" class="uni_input" value="{$uni_email}">
                </td>
            </tr>
            <tr>
                <td class="uni_row_title">
                    Коментар
                </td>
                <td class="uni_row_input">
                    <textarea id="uni_description" name="uni_description" class="uni_input"></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div style="display:flex;">
                        <input type="checkbox" name="uni_uslovia" value="uni_uslovia" id="uni_uslovia" />
                        <a href="catalog/view/theme/default/image/keys/uni_uslovia.pdf" style="color: #993300;" title="Общи условия за UniCredit лизинг." target="_blank">
                            &nbsp;Прочетох и съм съгласен с Общите условия на UniCredit
                        </a>
                    </div>
                </td>
            </tr>
        </table>
        {/if}
        <div class="uni_hr">&nbsp;</div>    
        <div class="uni_text_cc">C.C.Ver. {$uni_mod_version}</div>
    </div>
    <!--  Add UNI Credit -->
    <p class="cart_navigation" id="cart_navigation">
        {if $uni_total >= $uni_minstojnost}
            <button id="submit_uni" class="exclusive_large" type="submit">Потвърждаване на поръчката</button>
        {else}
        <p style="font-weight:bold;color:red;">Сумата във Вашата кошница е по-малка от разрешената за закупуване на изплащане. Моля върнете се във Вашата кошница и добавете продукти или променете количества за да достигнете минималната сума за покупка на изплащане, която е: {$uni_minstojnost}</p>
        <a href="{$link->getPageLink('order', true, NULL, "step=3")|escape:'html'}" >{l s='Към кошницата' mod='unipayment'}</a>
        {/if}
        <a href="{$link->getPageLink('order', true, NULL, "step=3")|escape:'html'}" >{l s='Други методи на плащане' mod='unipayment'}</a>
    </p>
</form>
<script type="text/javascript"><!--
var uniCalculationInProgress = false;

function updateUniSubmitState() {
    var shouldEnable = true;
    {if $uni_proces2 eq 1}
    shouldEnable = $('#uni_uslovia').prop('checked');
    {/if}

    if (uniCalculationInProgress) {
        shouldEnable = false;
    }

    document.getElementById('submit_uni').disabled = !shouldEnable;
}

function calculateUni(_uni_meseci) {
    uniCalculationInProgress = true;
    updateUniSubmitState();

    $.ajax({
        url : '{$link_to_calculateuni}',
        type : 'post',
        dataType: 'json',
        data : {
            uni_promo : '{$uni_promo}',
            uni_promo_data : '{$uni_promo_data}',
            uni_promo_meseci_znak : '{$uni_promo_meseci_znak}',
            uni_promo_meseci : '{$uni_promo_meseci}',
            uni_promo_price : '{$uni_promo_price}',
            uni_product_cat_id : '{$uni_product_cat_id}',
            uni_meseci : _uni_meseci,
            uni_total_price : $("#uni_price").val(),
            uni_service : '{$uni_service}',
            uni_parva : $("#uni_parva").val(),
            uni_user : '{$uni_user}',
            uni_password : '{$uni_password}',
            uni_sertificat : '{$uni_sertificat}',
            uni_liveurl : '{$uni_liveurl}',
            uni_real_ip : '{$uni_real_ip}',
            uni_unicid : '{$uni_unicid}',
            uni_eur : '{$uni_eur}'
        },
        success : function( json ) {
            document.getElementById("uni_obshto").value = json.result.uni_obshto;
            if (json.result.uni_obshto_second == 0) {
                document.getElementById("uni_obshto_second").value = json.result.uni_obshto;
            }else{
                document.getElementById("uni_obshto_second").value = json.result.uni_obshto + " (" + json.result.uni_obshto_second + ")";
            }
            document.getElementById("uni_mesecna").value = json.result.uni_mesecna;
            if (json.result.uni_mesecna_second == 0) {
                document.getElementById("uni_mesecna_second").value = json.result.uni_mesecna;
            }else{
                document.getElementById("uni_mesecna_second").value = json.result.uni_mesecna + " (" + json.result.uni_mesecna_second + ")";
            }
            document.getElementById("uni_obshtozaplashtane").value = json.result.uni_obshtozaplashtane;
            if (json.result.uni_obshtozaplashtane_second == 0) {
                document.getElementById("uni_obshtozaplashtane_second").value = json.result.uni_obshtozaplashtane;
            }else{
                document.getElementById("uni_obshtozaplashtane_second").value = json.result.uni_obshtozaplashtane + " (" + json.result.uni_obshtozaplashtane_second + ")";
            }
            document.getElementById("uni_glp").value = json.result.uni_glp;
            document.getElementById("uni_gpr").value = json.result.uni_gpr;
            document.getElementById("uni_kop").value = json.result.uni_kop;
        },
        error : function() {
            uniCalculationInProgress = false;
            updateUniSubmitState();
        },
        complete : function() {
            uniCalculationInProgress = false;
            updateUniSubmitState();
        }
    });
}

$(document).ready(function(e) {
    updateUniSubmitState();
    calculateUni({$uni_shema_current});
});

$("#uni_pogasitelni_vnoski").change(function(){
    calculateUni($("#uni_pogasitelni_vnoski").val());
});

$("#uni_parva_chec").change(function() {
    if ($('#uni_parva_chec').prop('checked')) {
        $("#uni_parva").attr("readonly", false);
    }else{
        $("#uni_parva").attr("readonly", true);
    }
});

$("#uni_uslovia").change(function() {
    updateUniSubmitState();
});

$("#uni_parva_button").click(function(){
    calculateUni($("#uni_pogasitelni_vnoski").val());
});
//--></script>
{/if}