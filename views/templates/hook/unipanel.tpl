{*
    * @File: unipanel.tpl
    * @Author: Ilko Ivanov
    * @Author e-mail: ilko.iv@gmail.com
    * @Publisher: Avalon Ltd
    * @Publisher e-mail: home@avalonbg.com
    * @Owner: Avalon Ltd
    * @Version: 1.3.0
*}
{if $uni_status_cp eq 'Yes'}
{if $uni_container_status eq 'Yes'}
{if $deviceis eq 'pc'}
<div class="uni_float" onclick="uniChangeContainer();">
    <img src="{$uni_logo}" class="uni-my-float">
</div>
{else}
<div class="uni_float" onclick="uniGoTo();">
    <img src="{$uni_logo}" class="uni-my-float">
</div>
{/if}
<div class="uni-label-container">
    <i class="fa fa-play fa-rotate-180 uni-label-arrow"></i>
    <div class="uni-label-text">
        <div style="padding-bottom:5px;"></div>
        <img src="{$uni_picture}">
        <div style="font-size:16px;padding-top:3px;">{$uni_container_txt1}</div>
        <p>{$uni_container_txt2}</p>
        <div class="uni-label-text-a"><a href="{$uni_backurl}" target="_blank" alt="ИНФОРМАЦИЯ ЗА ОНЛАЙН ПАЗАРУВАНЕ НА КРЕДИТ!">ИНФОРМАЦИЯ ЗА ОНЛАЙН ПАЗАРУВАНЕ НА КРЕДИТ!</a></div>
    </div>
</div>
<script type="application/javascript">
    function uniChangeContainer(){
        var uni_label_container = document.getElementsByClassName("uni-label-container")[0];
        if (uni_label_container.style.visibility == 'visible'){
            uni_label_container.style.visibility = 'hidden';
            uni_label_container.style.opacity = 0;
            uni_label_container.style.transition = 'visibility 0s, opacity 0.5s ease';
        }else{
            uni_label_container.style.visibility = 'visible';
            uni_label_container.style.opacity = 1;
        }
    }
    function uniGoTo(){
        window.open('{$uni_backurl}','_blank');
    }
</script>
{/if}
{/if}