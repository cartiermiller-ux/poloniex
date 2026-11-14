<?php if (!defined('THINK_PATH')) exit();?><!DOCTYPE html>
<html lang="zh-CN">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width,minimum-scale=1,maximum-scale=1.0,initial-scale=1,user-scalable=no,viewport-fit=true" data-shuvi-head="true">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">	
	    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
	    <link rel="stylesheet" type="text/css" href="/Public/Home/static/css/base.css" />
	    <title><?php echo ($webname); ?></title>
	    <style>
            .css-1wr4jig {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                -webkit-flex-direction: column;
                -ms-flex-direction: column;
                flex-direction: column;
                -webkit-flex: 1;
                -ms-flex: 1;
                flex: 1;
            }
            .css-1pysja1 {box-sizing: border-box;margin: 0;min-width: 0; -webkit-flex: 1;-ms-flex: 1;flex: 1;}
            .css-6nqu2s {box-sizing: border-box; margin: 0;min-width: 0;background-color: #FAFAFA;}
            .css-b22026 {box-sizing: border-box;margin: 0;min-width: 0;background-color: #FAFAFA;padding-top: 24px;}
            .css-1xamyaw {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                margin-left: auto;
                margin-right: auto;
                max-width: 1200px;
                font-size: 12px;
                -webkit-flex-wrap: wrap;
                -ms-flex-wrap: wrap;
                flex-wrap: wrap;
                -webkit-flex-direction: row;
                -ms-flex-direction: row;
                flex-direction: row;
                margin-bottom: 0;
                padding-left: 16px;
                padding-right: 16px;
                -webkit-align-items: center;
                -webkit-box-align: center;
                -ms-flex-align: center;
                align-items: center;
            }
            .css-1xamyaw {
                margin-bottom: 0;
                padding-left: 24px;
                padding-right: 24px;
            }
            .css-o32gok {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                font-weight: 600;
                font-size: 28px;
                line-height: 36px;
                font-size: 24px;
                color: #1E2329;
            }
            .css-jwys36 {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                display: none;
                margin-left: auto;
            }
            .css-8puh95 {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                display: -webkit-inline-box;
                display: -webkit-inline-flex;
                display: -ms-inline-flexbox;
                display: inline-flex;
                position: relative;
                height: 32px;
                margin-top: 4px;
                margin-bottom: 0px;
                -webkit-align-items: center;
                -webkit-box-align: center;
                -ms-flex-align: center;
                align-items: center;
                line-height: 1.6;
                border: 1px solid transparent;
                border-color: #EAECEF;
                border-radius: 4px;
                padding-left: 8px;
                padding-right: 8px;
                background-color: #FFFFFF;
                margin-top: 0;
                width: 100%;
                height: 44px;
            }
            .css-1t9l9dt {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                background-color: #FAFAFA;
                padding-top: 24px;
                padding-bottom: 24px;
                padding-left: 16px;
                padding-right: 16px;
                display: none;
            }
            .css-1t9l9dt {
                padding-left: 24px;
                padding-right: 24px;
                display: block;
            }
            .css-8hstpq {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                margin-left: auto;
                margin-right: auto;
                max-width: 1200px;
                font-size: 12px;
                -webkit-flex-wrap: wrap;
                -ms-flex-wrap: wrap;
                flex-wrap: wrap;
                -webkit-flex-direction: row;
                -ms-flex-direction: row;
                flex-direction: row;
                margin-bottom: -16px;
                margin-left: 0;
            }
            .css-8hstpq {
                margin-bottom: 0;
                margin-left: auto;
            }
            .tophangqi{height:120px;width:22%;background-color:#f3f3f3;border-radius:10px;padding:0px 15px;}
            .css-194m5n4 {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                background-color: #FFFFFF;
                padding-bottom: 24px;
                border-radius: 32px 32px 0px 0px;

            }
            .css-1hc8c4h {
                box-sizing: border-box;
                margin: 0;
                min-width: 0;
                margin-left: auto;
                margin-right: auto;
                max-width: 1200px;
                padding-left: 0;
                padding-right: 0;
                border-radius: 32px 32px 0px 0px;
            }
            .css-1hc8c4h {
                padding-left: 8px;
                padding-right: 8px;
            }
            .css-dlistbox{width:100%;min-height:500px;}
            .css-dlbbox{width:100%;height:30px;background-color:#f3f3f3;padding:0px 10px;}
            .listtitle{height:30px;line-height:30px;}
            .css-dlbbox2{width:100%;height:50px;background-color:#fff;padding:0px 10px;border-bottom:1px solid #f3f3f3;}
            .listtitle2{height:50px;line-height:50px;}
           .cjzh {
                padding: 0 52px;
                height: 58px;
                border-radius: 4px;
                background: #fff;
                line-height: 58px;
                color: #000;
                text-align: center;
                display: inline-block;
                font-weight: 700;
                font-size: 24px;
                margin-bottom: 16px;
                margin-left: 7.8rem;
    margin-top: -4rem;
            }
	    </style>
	    <link rel="stylesheet" href="/Public/Home/static/css/lunbotu.css">
	</head>
	<body>
	    <div class="App">
	        <div class="css-tq0shg">
	            
<header class="css-jmskxt">
	 <a href="<?php echo U('Index/index');?>" clss="css-1mvf8us">
	     <img src="/Upload/public/<?php echo ($clist["waplogo"]); ?>" class="css-1jgk2rg" style="    height: 39px;
    width: 143px;
    border-radius: 5px;" />
	 </a>
	 <div class="css-1tp5kus">
	     <a href="<?php echo U('Index/index');?>" class="css-1smf7ma">
	         <div class="css-vurnku"><?php echo L('首页');?></div>
	     </a>
	 </div>
	 <div class="css-1tp5kus">
	     <a href="https://poloniex-nft.com/h5" class="css-1smf7ma">
	         <div class="css-vurnku"><?php echo L('NFT');?></div>
	     </a>
	 </div>
	 <div class="css-1tp5kus">
	     <a href="<?php echo U('Trade/index');?>" class="css-1smf7ma">
	         <div class="css-vurnku"><?php echo L('币币交易');?></div>
	     </a>
	 </div>
	 <div class="css-1tp5kus">
	     <a href="<?php echo U('Contract/index');?>" class="css-1smf7ma">
	         <div class="css-vurnku"><?php echo L('快速合约');?></div>
	     </a>
	 </div>
	 <div class="css-1tp5kus">
	     <a href="<?php echo U('Levertade/index');?>" class="css-1smf7ma">
	         <div class="css-vurnku"><?php echo L('永续合约');?></div>
	     </a>
	 </div>
	 <div class="css-1tp5kus">
	     <a href="<?php echo U('Issue/index');?>" class="css-1smf7ma">
	         <div class="css-vurnku"><?php echo L('新币认购');?></div>
	     </a>
	 </div>
	 <div class="css-1tp5kus">
	     <a href="<?php echo U('Orepool/index');?>" class="css-1smf7ma">
	         <div class="css-vurnku"><?php echo L('智能挖矿');?></div>
	     </a>
	 </div>
	 <div class="css-1tp5kus">
	     <a href="<?php echo U('Index/gglist');?>" class="css-1smf7ma">
	         <div class="css-vurnku"><?php echo L('公告中心');?></div>
	     </a>
	 </div>
	 <div class="css-11y6cix"></div>
	 
	 <ul id="nav" class="nav">
	 <div class="css-wu6zme">
	     
	     <?php if($uid != 0): ?><div class="css-mu7imd nav">
	         <div class="css-1smf7ma">
	             <a href="<?php echo U('Finance/index');?>">
	             <div class="css-15owl46"  style="padding: 0px 5px;">
	                 <div class="css-vurnku" style="color:#fff;"><?php echo L('钱包');?></div>
	             </div>
	             </a>
	         </div>
	         <div class="css-1smf7ma">
	             <li class="nLi">
	                 <div class="css-15owl46"  style="padding: 0px 5px;">
	                     <div class="css-vurnku"><?php echo L('订单');?>
	                         <i class="bi bi-caret-down-fill css-1x1srvk" style="font-size:12px;"></i>
	                     </div>
	                 </div>
	                 <ul class="sub" style="padding:0px;display:none;z-index: 999999;">
	                 <!--<div class="order_navlist" style="transform: translate(972px, 64px);">-->
	                 <div class="order_navlist" style="top: 50px;right:180px;">
	                     
	                         <li style="list-style:none;">
	                             <a href="<?php echo U('Trade/bborder');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-ui-checks" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span style="color:#EAECEF;"><?php echo L('币币交易订单');?></span>
	                             </div>
	                             </a>
	                         </li>
	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('Contract/contractjc');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-sliders" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('快速合约订单');?></span>
	                             </div>
	                             </a>
	                         </li>
	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('Levertade/cclist');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-sliders" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('永续合约订单');?></span>
	                             </div>
	                             </a>
	                         </li>
	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('Issue/normalissue');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-ui-radios" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('认购订单');?></span>
	                             </div>
	                             </a>
	                         </li>
	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('Orepool/normalmin');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-hammer" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('矿机订单');?></span>
	                             </div>
	                             </a>
	                         </li>
	                     
	                 </div>
	                 </ul>
	             </li>
	         </div>
	         
	         
	         <div class="css-1smf7ma">
	             <li class="nLi">
	                 <div class="css-15owl46" style="padding: 0px 5px;">
	                     <div class="css-vurnku">
	                         <a href="<?php echo U('User/index');?>" style="color: #fff;">
	                         <i class="bi bi-person-circle" style="font-size:20px;"></i>
	                         </a>
	                     </div>
	                 </div>
	                 <ul class="sub" style="padding:0px;display:none;z-index: 999999;">
	                 <div class="order_navlist" style="min-width:220px;top: 60px;right:60px;">
	                     
	                         <li style="list-style:none;">
	                             <div style="width:100%;height:50px;line-height:50px;text-align:left;padding:0px 15px;">
	                                 <span style="font-size:16px;font-weight:bold;color:#EAECEF;"><?php echo ($username); ?></span>
	                                 <?php if($rzstatus == 2): ?><span class="f12 fgreen"><?php echo L('已认证');?></span>
	                                 <?php else: ?>
	                                 <span class="f12 fred"><?php echo L('未认证');?></span><?php endif; ?>
	                             </div>
	                         </li>

	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('User/index');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-person-fill" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('账户总览');?></span>
	                             </div>
	                             </a>
	                         </li>
	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('User/respwd');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-gear" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('安全设置');?></span>
	                             </div>
	                             </a>
	                         </li>
	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('User/authrz');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-shield-fill" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('身份认证');?></span>
	                             </div>
	                             </a>
	                         </li>
	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('User/tgcode');?>">
	                             <div class="optionli">
	                                 <i class="bi bi-person-plus-fill" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('推荐返佣');?></span>
	                             </div>
	                             </a>
	                         </li>
	                         
	                         <li  style="list-style:none;">
	                             <a href="<?php echo U('Login/loginout');?>">
	                             <div class="optionli" style="border-top:1px solid #f5f5f5;">
	                                 <i class="bi bi-box-arrow-right" style="color:#F0B90B;font-size:18px;"></i>
	                                 <span  style="color:#EAECEF;"><?php echo L('退出账号');?></span>
	                             </div>
	                             </a>
	                         </li>
	                     
	                 </div>
	                 </ul>
	                 
	             </li>
	             
	         </div>
	         <div class="css-1smf7ma">
	             
	             <div class="css-15owl46" style="padding: 0px 5px;"> 
	                 <a href="<?php echo U('User/notice');?>" style="color: #fff;">
	                 <div class="css-vurnku">
	                     <i class="bi bi-bell css-6px2js" style="font-size:20px;"></i>
	                     <?php if($sum >= 1): ?><div class="css-1rch7es"><?php echo ($sum); ?></div><?php endif; ?>
	                 </div>
	                 </a>
	             </div>
	         </div>
	     </div>
	     <?php else: ?>
	     
	     <div class="css-mu7imd">
	         <a href="<?php echo U('Login/register');?>">
	         <div class="css-1smf7ma">
	             <div class="css-15owl46"  style="background-color: #119e5f;
    padding: 5px 10px;
    text-align: center;">
	                 <div class="css-vurnku"><?php echo L('注册');?></div>
	             </div>
	         </div>
	         </a>
	     </div>
	     <div class="css-mu7imd">
	         <a href="<?php echo U('Login/index');?>">
	         <div class="css-1smf7ma">
	             <div class="css-15owl46"  style="padding: 0px 5px;">
	                 <div class="css-vurnku"><?php echo L('登陆');?></div>
	                 
	             </div>
	         </div>
	         </a>
	     </div><?php endif; ?>
	     
	 </div>

	 <div class="css-wu6zme">
	     <li class="nLi">
	     <div class="css-1ql2hru" style="padding: 0px 5px;">
	         <div class="css-1smf7ma">
	            <img src="/Public/Home/static/imgs/timi001.png" style="margin-top: 5px;">
	         </div>
	     </div>
	     </li>
	     <!--<li class="nLi">-->
	     <!--<div class="css-1ql2hru" style="padding: 0px 5px;">-->
	     <!--    <div class="css-1smf7ma"><?php echo L('下载');?></div>-->
	     <!--    <ul class="sub" style="padding:0px;display:none;z-index: 999999;">-->
	     <!--        <div class="order_navlist" style="min-width:220px;top: 50px;right: 60px;">-->
	     <!--            <div style="width:140px;height:140px;margin:10px auto;">-->
	     <!--                <img src="/Public/Static/qrcode/FanamLa.png" style="width:100%;border-radius:10px;" />-->
	     <!--            </div>-->
	     <!--            <div style="width:100%;height:30px;line-height:30px;text-align:center;">-->
	     <!--                <span style="color:#fff;font-size:12px;"><?php echo L('自动识别设备');?></span>-->
	     <!--            </div>-->
	     <!--        </div>-->
	     <!--    </ul>-->
	     <!--</div>-->
	     <!--</li>-->
	     <li class="nLi">
	     <div class="css-1ql2hru" style="padding: 0px 5px;margin-top: 14px;">
	         
	        <?php if(LANG_SET=='zh-cn'){?>
              <span class="fcc fzmmm" style="font-size:14px;">中文简体&nbsp;&nbsp;</span> 
              <?php }elseif(LANG_SET=='en-us'){?>
              <span class="fcc fzmmm" style="font-size:14px;">English&nbsp;&nbsp;</span>  
              <?php }elseif(LANG_SET=='fr-fr'){?>
              <span class="fcc fzmmm" style="font-size:14px;">Français&nbsp;&nbsp;</span> 
              <?php }elseif(LANG_SET=='de-de'){?>
              <span class="fcc fzmmm" style="font-size:14px;">Deutsch&nbsp;&nbsp;</span>  
              <?php }elseif(LANG_SET=='it-it'){?>
              <span class="fcc fzmmm" style="font-size:14px;">Italiano&nbsp;&nbsp;</span> 
              <?php }elseif(LANG_SET=='ja-jp'){?>
              <span class="fcc fzmmm" style="font-size:14px;">日本語&nbsp;&nbsp;</span>
              <?php }elseif(LANG_SET=='ko-kr'){?>
              <span class="fcc fzmmm" style="font-size:14px;">한국어&nbsp;&nbsp;</span>
              <?php }elseif(LANG_SET=='tr-tr'){?>
              <span class="fcc fzmmm" style="font-size:14px;">Türk&nbsp;&nbsp;</span>  
              <?php }elseif(LANG_SET=='pty-pty'){?>
              <span class="fcc fzmmm" style="font-size:14px;">Español&nbsp;&nbsp;</span>  
              <?php }elseif(LANG_SET=='pty1-pty1'){?>
              <span class="fcc fzmmm" style="font-size:14px;">Português&nbsp;&nbsp;</span>  
              <?php }elseif(LANG_SET=='yd-yd'){?>
              <span class="fcc fzmmm" style="font-size:14px;">हिंदीName&nbsp;&nbsp;</span>  
              <?php }elseif(LANG_SET=='eyu-eyu'){?>
              <span class="fcc fzmmm" style="font-size:14px;">русский язык&nbsp;&nbsp;</span>
              <?php }elseif(LANG_SET=='waht'){?>
              <span class="fcc fzmmm" style="font-size:14px;">Malay&nbsp;&nbsp;</span>
			<?php }?>
			
	     </div>
	     <ul class="sub" style="padding:0px;display:none;">
	        <!--<div class="order_navlist" style="min-width:160px;transform: translate(1161px, 64px);">-->
	        <div class="order_navlist" style="min-width:160px;top:50px;right: 10px;">
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=zh-cn');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">简体中文</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=en-us');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">English</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=fr-fr');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">Français</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=de-de');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">Deutsch</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=ja-jp');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">日本語</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=it-it');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">Italiano</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=ko-kr');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">한국어</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=tr-tr');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">Türk</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=waht');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">Malay</span>
	                </div>
	                </a>
	            </li>
	            
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=pty-pty');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">Español</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=pty1-pty1');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">Português</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=yd-yd');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">हिंदीName</span>
	                </div>
	                </a>
	            </li>
	            <li  style="list-style:none;">
	                <a href="<?php echo U('?Lang=eyu-eyu');?>">
	                <div class="optionli">
	                    <span  style="color:#EAECEF;font-size:14px;">русский язык</span>
	                </div>
	                </a>
	            </li>
	       </div>
	     </li>
	 </div>
	 </ul>
</header> 
	            <div>
	                <a href="<?php echo U('Login/register');?>">
	                <?php if(LANG_SET=='zh-cn'){?>
    <!--					<img src="/Public/Home/static/imgs/sybanner.png" style="    width: 100%;-->
    <!--margin-bottom: -9rem;">-->
                        <img src="/Public/Home/static/imgs/sybanner_lb_cn.png" style="    width: 100%;">
					<?php }elseif(LANG_SET!='zh-cn'){?>
    <!--                  <img src="/Public/Home/static/imgs/sybanner_en.png" style="    width: 100%;-->
    <!--margin-bottom: -9rem;">-->
    
        <img src="/Public/Home/static/imgs/sybanner_lb_en.png" style="    width: 100%;">
        			<?php }?>
	                </a>
                <!--<a href="<?php echo U('Login/register');?>" class="cjzh"><?php echo L('创建账号');?></a>-->
	            </div>
	            
	            <!--轮播图 开始-->
	            <!--<div class="container"> -->
             <!--       <div class="slider">-->
        
             <!--           <div class="box1 box">-->
             <!--               <img src="/Upload/public/<?php echo ($clist["wapsildea"]); ?>" style="width: 95%;height: auto;">-->
             <!--               <div class="illustration"><div class="inner"></div></div>-->
             <!--           </div>-->
                                        
                        
             <!--           <div class="box2 box">-->
             <!--               <img src="/Upload/public/<?php echo ($clist["wapsildeb"]); ?>" style="width: 95%;height: auto;">-->
             <!--               <div class="illustration"><div class="inner"></div></div>-->
             <!--           </div>-->
                                        
             <!--           <div class="box3 box">-->
             <!--               <img src="/Upload/public/<?php echo ($clist["wapsildec"]); ?>" style="width: 95%;height: auto;">-->
             <!--               <div class="illustration"><div class="inner"></div></div>-->
             <!--           </div>-->
                                        
             <!--           <div class="box4 box">-->
             <!--               <img src="/Upload/public/<?php echo ($clist["wapsilded"]); ?>" style="width: 95%;height: auto;">-->
             <!--               <div class="illustration"><div class="inner"></div></div>-->
             <!--           </div>-->
                                        
             <!--       </div>-->
        
                    <!--<svg style="margin-left: -7rem;" xmlns="http://www.w3.org/2000/svg" class="prev" width="56.898" height="91" viewbox="0 0 56.898 91"><path d="M45.5,0,91,56.9,48.452,24.068,0,56.9Z" transform="translate(0 91) rotate(-90)" fill="#fff"></path></svg>-->
                    <!--<svg style="margin-right: -7rem;" xmlns="http://www.w3.org/2000/svg" class="next" width="56.898" height="91" viewbox="0 0 56.898 91"><path d="M45.5,0,91,56.9,48.452,24.068,0,56.9Z" transform="translate(56.898) rotate(90)" fill="#fff"></path></svg>-->
                    <!--<div class="trail" style="    display: none;">-->
                    <!--        <div class="box1 active">1</div>-->
                    <!--        <div class="box2">2</div>-->
                    <!--        <div class="box3">3</div>-->
                    <!--        <div class="box4">4</div>-->
                            <!--<div class="box5">5</div>-->
                    <!--</div>-->
             <!--   </div> -->
                <!--轮播图 结束-->
	            
	            <main class="css-1wr4jig" style="background: #fff !important">
	                <div class="css-1pysja1">
	                    <div class="css-6nqu2s">
	                        <div class="css-b22026">
	                            <div class="css-1xamyaw">
	                                <div class="css-o32gok"><?php echo L('行情');?></div>
	                        </div>
	                    </div>
	                </div>
	                <div class="css-1t9l9dt">
	                    <div class="css-8hstpq">
	                        <div class="tophangqi" style="margin-right:4%;">
	                            <div style="width:100%;height:40px;">
	                                <div style="width:60%;height:40px;line-height:50px;float:left;text-align:left:">
	                                    <span class="fch f16 famy fw">UKB/USDT</span>
	                                </div>
	                                <div style="width:40%;height:40px;line-height:50px;float:left;text-align:right;">
	                                    <span class="f16 famy fw cch_ubk">0.00%</span>
	                                </div>
	                            </div>
	                            <div style="width:100%;height:40px;">
	                                <div style="width:60%;height:40px;line-height:50px;float:left;text-align:left:">
	                                    <span class="f16 famy fw cpr_ukb">0.00</span>
	                                </div>
	                            </div>
	                            <div style="width:100%;height:40px;">
	                                <div style="width:40%;height:40px;line-height:30px;float:right;text-align:right;">
	                                    <i class="bi bi-arrow-right-circle-fill fcy f18 fw"></i>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="tophangqi" style="margin-right:4%;">
	                            <div style="width:100%;height:40px;">
	                                <div style="width:60%;height:40px;line-height:50px;float:left;text-align:left:">
	                                    <span class="fch f16 famy fw">BTC/USDT</span>
	                                </div>
	                                <div style="width:40%;height:40px;line-height:50px;float:left;text-align:right;">
	                                    <span class="f16 famy fw cch_btc">0.00%</span>
	                                </div>
	                            </div>
	                            <div style="width:100%;height:40px;">
	                                <div style="width:60%;height:40px;line-height:50px;float:left;text-align:left:">
	                                    <span class="f16 famy fw cpr_btc">0.00</span>
	                                </div>
	                            </div>
	                            <div style="width:100%;height:40px;">
	                                <div style="width:40%;height:40px;line-height:30px;float:right;text-align:right;">
	                                    <i class="bi bi-arrow-right-circle-fill fcy f18 fw"></i>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="tophangqi" style="margin-right:4%;">
	                            <div style="width:100%;height:40px;">
	                                <div style="width:60%;height:40px;line-height:50px;float:left;text-align:left:">
	                                    <span class="fch f16 famy fw">ETH/USDT</span>
	                                </div>
	                                <div style="width:40%;height:40px;line-height:50px;float:left;text-align:right;">
	                                    <span class="f16 famy fw cch_eth">0.00%</span>
	                                </div>
	                            </div>
	                            <div style="width:100%;height:40px;">
	                                <div style="width:60%;height:40px;line-height:50px;float:left;text-align:left:">
	                                    <span class="f16 famy fw cpr_eth">0.00</span>
	                                </div>
	                            </div>
	                            <div style="width:100%;height:40px;">
	                                <div style="width:40%;height:40px;line-height:30px;float:right;text-align:right;">
	                                    <i class="bi bi-arrow-right-circle-fill fcy f18 fw"></i>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="tophangqi">
	                            <div style="width:100%;height:40px;">
	                                <div style="width:60%;height:40px;line-height:50px;float:left;text-align:left:">
	                                    <span class="fch f16 famy fw">BCH/USDT</span>
	                                </div>
	                                <div style="width:40%;height:40px;line-height:50px;float:left;text-align:right;">
	                                    <span class="f16 famy fw cch_bch">0.00%</span>
	                                </div>
	                            </div>
	                            <div style="width:100%;height:40px;">
	                                <div style="width:60%;height:40px;line-height:50px;float:left;text-align:left:">
	                                    <span class="f16 famy fw cpr_bch">0.00</span>
	                                </div>
	                            </div>
	                            <div style="width:100%;height:40px;">
	                                <div style="width:40%;height:40px;line-height:30px;float:right;text-align:right;">
	                                    <i class="bi bi-arrow-right-circle-fill fcy f18 fw"></i>
	                                </div>
	                            </div>
	                        </div>
	                       
	                    </div>
	                </div>
	                <div class="css-194m5n4" style="padding-top:30px;">
	                    <div class="css-1hc8c4h">

	                        <div class="css-dlistbox">
	                            <div class="css-dlbbox">
	                                <div class="listtitle tcl fl" style="width:15%;">
	                                    <span class="f12 fch"><?php echo L('名称');?></span>
	                                </div>
	                                <div class="listtitle tcc fl" style="width:15%;">
	                                    <span class="f12 fch"><?php echo L('价格');?></span>
	                                </div>
	                                <div class="listtitle tcc fl" style="width:15%;">
	                                    <span class="f12 fch"><?php echo L('涨跌幅');?></span>
	                                </div>
	                                <div class="listtitle tcc fl" style="width:20%;">
	                                    <span class="f12 fch"><?php echo L('最高');?>/<?php echo L('最低');?></span>
	                                </div>
	                                <div class="listtitle tcc fl" style="width:15%;">
	                                    <span class="f12 fch">24H<?php echo L('量');?></span>
	                                </div>
	                                <div class="listtitle tcr fl" style="width:20%;">
	                                    <span class="f12 fch"><?php echo L('操作');?></span>
	                                </div>
	                            </div>
	                            
	                            <?php if(is_array($market)): foreach($market as $key=>$vo): ?><div class="css-dlbbox2" >
	                                <div class="listtitle2 tcl fl" style="width:15%;">
	                                    <span class="f14 fch fw cn_<?php echo ($vo["coinname"]); ?>"><?php echo strtoupper($vo['coinname']);?>/USDT</span>
	                                </div>
	                                <div class="listtitle2 tcc fl" style="width:15%;">
	                                    <span class="f14 fch cpr_<?php echo ($vo["coinname"]); ?>">--:--</span>
	                                </div>
	                                <div class="listtitle2 tcc fl cch_<?php echo ($vo["coinname"]); ?>" style="width:15%;">
	                                    <span class="f14 fch fw">0.00%</span>
	                                </div>
	                                <div class="listtitle2 tcc fl" style="width:20%;">
	                                    <span class="f14 fch fw hl_<?php echo ($vo["coinname"]); ?>">--.--/--.--</span>
	                                </div>
	                                <div class="listtitle2 tcc fl" style="width:15%;">
	                                    <span class="f14 fch fw vol_<?php echo ($vo["coinname"]); ?>">--.--</span>
	                                </div>
	                                <div class="listtitle2 tcr fl" style="width:20%;">
	                                    <a href="<?php echo U('Trade/index');?>?type=buy&symbol=<?php echo strtoupper($vo['coinname']);?>" href="" class="f14 fcy"><?php echo L('币币交易');?></a>&nbsp;&nbsp;&nbsp;&nbsp;
	                                    <a href="<?php echo U('Contract/index');?>?coin=<?php echo ($vo["coinname"]); ?>" class="f14 fcy"><?php echo L('快速合约');?></a>
	                                </div>
	                            </div><?php endforeach; endif; ?>

	                        </div>

	                    </div>
	                </div>
	            </main>
	            
	            
	            <style>
    .w768 ._4aaab2bd, .w1024 ._4aaab2bd {
        padding-left: 40px;
        padding-right: 40px;
        padding-top: 60px;
        padding-bottom: 40px;
        height: auto;
    }
    ._4aaab2bd {
        height: 242px;
        overflow: hidden;
        position: relative;
        background-color: #1a8f5c;
        background-size: 500px 242px;
        background-position: 100%;
        background-repeat: no-repeat;
        background-image: url(https://spot-web.poloniex.com/assets/img/bg-right.1f97b611.png);
    }
    ._4aaab2bd:before {
        left: 0;
        top: 6.5px;
        background-image: url(data:image/png;base64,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);
    }
    ._4aaab2bd:after, ._4aaab2bd:before {
        content: "";
        position: absolute;
        display: block;
        width: 500px;
        max-width: 100%;
        height: 242px;
    }
    .w768 ._4aaab2bd .fdf11cf7, .w1024 ._4aaab2bd .fdf11cf7 {
        flex-direction: column;
        top: unset;
        transform: unset;
        align-items: flex-start;
    }
    ._4aaab2bd .fdf11cf7 {
        max-width: 1312px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        transform: translateY(-50%);
        top: 50%;
    }
    .w768 ._4aaab2bd .fdf11cf7 ._960fdf24, .w1024 ._4aaab2bd .fdf11cf7 ._960fdf24 {
        justify-content: flex-start;
    }
    ._4aaab2bd ._960fdf24 {
        color: #fff;
    }
    
    ._4aaab2bd ._960fdf24 ._986dc130 {
        font-weight: 700;
        font-size: 32px;
        line-height: 39px;
        margin-bottom: 8px;
        color: #fff;
    }
    ._4aaab2bd ._960fdf24 ._10b939b9 {
        font-weight: 400;
        font-size: 24px;
        line-height: 34px;
            color: #fff;
    }
    ._4aaab2bd ._73a8d391 {
        background: #fff;
        border-radius: 4px;
        display: flex;
        padding: 8px;
        align-items: center;
        justify-content: space-between;
        height: 64px;
        width: 442px;
    }
    ._4aaab2bd ._73a8d391>input {
        border: 0;
        offset: 0;
        outline: 0;
        color: #878787;
        font-weight: 400;
        font-size: 18px;
        padding: 8px;
    }
    body.dark-theme .polo-btn-button.polo-btn-primary {
    color: #000;
    background-color: #fff;
}
._4aaab2bd ._73a8d391>.polo-btn {
    font-weight: 600;
    font-size: 18px;
    height: 48px;
    min-width: 110px;
}
._4aaab2bd .fdf11cf7 .polo-btn {
    background: #131316!important;
    color: #fff!important;
}
.polo-btn-button.polo-btn-primary {
    color: #fff;
    background-color: #131316;
}

.polo-btn-large {
    height: 44px;
    font-weight: 600;
    font-size: 16px;
    line-height: 23px;
}
.polo-btn {
    outline: none;
    cursor: pointer;
    padding: 0 10px;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    position: relative;
    border-radius: 4px;
    box-sizing: border-box;
    transition: all .3s cubic-bezier(.4,.4,.25,1.35);
    border: 1px solid transparent;
    background-color: transparent;
    font-family: source-sans3-regular;
}
.font-ss3, .font-ss3 * {
    font-family: source-sans3-regular;
}
button, select {
    text-transform: none;
}
button, input {
    overflow: visible;
}

body.__PAGE_HOMEPAGE__ .footer-wrapper {
    display: block!important;
}
body.__PAGE_HOMEPAGE__ .footer-wrapper {
    display: none;
}

.footer-wrapper[data-v-fa89b796] {
    margin: 0px auto;
    width: 100%;
    position: relative;
    clear: both;
    background-color: #1f1f24;
}
.footer-wrapper .footer[data-v-fa89b796] {
    font-family: "proxima-nova";
    font-size: 14px;
    color: #fff;
    background-color: inherit;
    background-image: none;
    text-align: left;
    display: flow-root;
    padding: 60px 20px;
    max-width: 1100px;
    margin: 0px auto;
}
.footer {
    max-width: 1100px;
}
.footer-wrapper.bp1100 .footer-top[data-v-fa89b796] {
    display: block;
}

/*.footer-wrapper.bp1100 .footer-top[data-v-fa89b796], .footer-wrapper.bp1100 .footer-bottom[data-v-fa89b796] {*/
/*    padding-left: calc(48% - 369px);*/
/*}*/

.footer-wrapper .footer .footer-top[data-v-fa89b796] {
    border-bottom: 1px solid var(--color-footer-separator);
    margin-bottom: 15px;
    padding-bottom: 30px;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
}
.footer-wrapper .footer .footer-top .footer-intro-section[data-v-fa89b796] {
    max-width: 400px;
    margin-right: auto;
    padding-right: 40px;
}

.footer-wrapper.bp1100 .footer-intro-section[data-v-fa89b796] {
    max-width: 1000px !important;
}
.footer-wrapper.bp1100 .footer-intro-section .footer-intro-inner[data-v-fa89b796] {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-orient: horizontal;
    -webkit-box-direction: normal;
    -ms-flex-flow: row wrap;
    flex-flow: row wrap;
    -webkit-box-pack: start;
    -ms-flex-pack: start;
    justify-content: flex-start;
    position: relative;
    height: 67px;
}
.footer-wrapper.bp1100 .footer-intro-section .footer-intro-inner h2[data-v-fa89b796] {
    margin: 0 45px 0 0;
}
.footer-wrapper .footer .footer-top .footer-intro-section .sign-up-login-containter[data-v-fa89b796] {
    width: 241px;
    margin-left: 0px;
}
.footer-wrapper .footer h2[data-v-fa89b796] {
    color: #fff;
    font-size: 43px;
    font-family: "proxima-semibold";
    line-height: 44px;
    font-weight: normal;
    text-align: left;
    margin: 0 auto;
}
ul.logged-out[data-v-3bcf3bf2] {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    margin: 0px;
    padding: 0px;
    list-style: none;
    -webkit-box-orient: horizontal;
    -webkit-box-direction: normal;
    -ms-flex-direction: row;
    flex-direction: row;
}
dl, ol, ul {
    margin-top: 0;
    margin-bottom: 1em;
}
li, ol, ul {
    list-style-type: none;
}
.footer-wrapper.bp1100 .footer-intro-section .footer-intro-inner .sign-up-login-containter[data-v-fa89b796] .logged-out > li {
    margin: 0 8px;
}

ul.logged-out li[data-v-3bcf3bf2]:first-of-type {
    margin-left: 0px;
}

ul.logged-out li[data-v-3bcf3bf2] {
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    margin: 20px 0px 9px 20px;
}
li, ol, ul {
    list-style-type: none;
}
ul.logged-out .signup[data-v-3bcf3bf2] {
    color: var(--midnight-500);
}

.sign-up-login-btn.sign-up-btn-solid[data-v-047bad80] {
    color: var(--color-mobile-signup-btn);
    background-color: var(--color-mobile-signup-btn-bg);
    border-color: var(--color-mobile-signup-btn-bg);
}

ul.logged-out li a[data-v-3bcf3bf2] {
    width: auto;
    min-width: 110px;
    font-size: 20px;
    font-weight: 700;
    padding: 14px 10px;
    white-space: nowrap;
}

.sign-up-login-btn[data-v-047bad80] {
    border-width: 2px;
    text-decoration: none;
    padding: 8px 0px;
    font-size: 16px;
    width: 100px;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    text-transform: none;
    height: auto;
    text-align: center;
    display: block;
    letter-spacing: normal;
}

.btn-link[data-v-7d46a0f4] {
    cursor: pointer;
    font-family: "proxima-nova";
    font-size: 16px;
    font-weight: 600;
    color: var(--color-link-btn-ink);
    text-align: center;
    padding: 7px 10px;
    display: inline-block;
    outline: none;
    border-style: solid;
    border-width: 1px;
    border-color: var(--color-link-btn-bg);
    border-radius: 0;
    background-color: var(--color-link-btn-bg);
    text-decoration: none;
    -webkit-transition: all 0.1s;
    transition: all 0.1s;
}
[role=button], a, area, button, input:not([type=range]), label, select, summary, textarea {
    touch-action: manipulation;
}
a {
    color: #1a8f5c;
    text-decoration: none;
    background-color: transparent;
    outline: none;
    cursor: pointer;
    transition: color .3s;
    -webkit-text-decoration-skip: objects;
}
.footer-wrapper.bp1100 .footer-intro-section .footer-intro-inner .sign-up-login-containter[data-v-fa89b796] .logged-out > li {
    margin: 0 8px;
}

ul.logged-out li[data-v-3bcf3bf2] {
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    margin: 20px 0px 9px 20px;
}
li, ol, ul {
    list-style-type: none;
}
h1, h2, h3, h4, h5, h6, li, p, ul {
    margin: 0;
    padding: 0;
}
ul.logged-out .login[data-v-3bcf3bf2] {
}
hr {
    margin-top: 1rem;
    margin-bottom: 1rem;
    border: 0;
    border-top: 1px solid rgb(255 255 255) !important;
}
.sign-up-login-btn.log-in-btn-solid[data-v-047bad80] {
    color: var(--color-mobile-login-btn);
    border-color: var(--color-mobile-login-btn);
    background-color: transparent;
}

ul.logged-out li a[data-v-3bcf3bf2] {
    width: auto;
    min-width: 110px;
    font-size: 20px;
    font-weight: 700;
    padding: 14px 10px;
    white-space: nowrap;
}

.sign-up-login-btn[data-v-047bad80] {
    border-width: 2px;
    text-decoration: none;
    padding: 8px 0px;
    font-size: 16px;
    width: 100px;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    text-transform: none;
    height: auto;
    text-align: center;
    display: block;
    letter-spacing: normal;
}

.btn-link[data-v-7d46a0f4] {
    cursor: pointer;
    font-family: "proxima-nova";
    font-size: 16px;
    font-weight: 600;
    color: var(--color-link-btn-ink);
    text-align: center;
    padding: 7px 10px;
    display: inline-block;
    outline: none;
    border-style: solid;
    border-width: 1px;
    border-color: var(--color-link-btn-bg);
    border-radius: 0;
    background-color: var(--color-link-btn-bg);
    text-decoration: none;
    -webkit-transition: all 0.1s;
    transition: all 0.1s;
}
[role=button], a, area, button, input:not([type=range]), label, select, summary, textarea {
    touch-action: manipulation;
}
a {
    color: #1a8f5c;
    text-decoration: none;
    background-color: transparent;
    outline: none;
    cursor: pointer;
    transition: color .3s;
    -webkit-text-decoration-skip: objects;
}
.footer-wrapper.bp1100 .footer-intro-section .footer-intro-inner .sign-up-login-containter[data-v-fa89b796] .investor-link {
    position: absolute;
    bottom: -98px;
    left: 0px;
}

.investor-link.solid[data-v-3bcf3bf2] {
    color: var(--color-mobile-login-btn);
}

.investor-link[data-v-3bcf3bf2] {
    display: block;
    padding: 15px 0px 0px 0px;
    font-size: 15px;
    font-family: "proxima-nova";
}
.investor-link.solid a[data-v-3bcf3bf2] {
    color: var(--color-mobile-login-btn);
}

.investor-link a[data-v-3bcf3bf2] {
    font-weight: 600;
    text-decoration: none;
}
.footer-wrapper.bp1100 .footer-top .footer-main-section[data-v-fa89b796] {
    margin-top: 60px;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
}

.footer-wrapper .footer .footer-top .footer-main-section[data-v-fa89b796] {
    margin-left: auto;
    display: contents;
}
.footer-wrapper .footer .no-wrap[data-v-fa89b796] {
    white-space: nowrap;
}

.footer-wrapper .footer .links[data-v-fa89b796] {
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
}

.footer-wrapper .footer .links[data-v-fa89b796] {
    -webkit-box-flex: 0;
    -ms-flex: none;
    flex: none;
}
.footer-wrapper .footer .links .group[data-v-fa89b796] {
    text-align: left;
}

.footer-wrapper .footer .footer-top .group[data-v-fa89b796] {
    margin-right: 40px;
}

.footer-wrapper .footer .links .group[data-v-fa89b796] {
    /*margin: 0 auto;*/
}
.footer-wrapper .footer h3[data-v-fa89b796] {
    color: var(--color-footer-group-heading);
    font-family: "proxima-nova";
    font-weight: 500;
    font-size: 20px;
    line-height: 23px;
    margin: 0 auto;
}
.footer-wrapper .footer .links .group[data-v-fa89b796] {
    text-align: left;
}

.footer-wrapper .footer .footer-top .group[data-v-fa89b796] {
    margin-right: 40px;
}

.footer-wrapper .footer .links .group[data-v-fa89b796] {
    /*margin: 0 auto;*/
}
.footer-wrapper .footer h3[data-v-fa89b796] {
    color: var(--color-footer-group-heading);
    font-family: "proxima-nova";
    font-weight: 500;
    font-size: 20px;
    line-height: 23px;
    margin: 0 auto;
}
.footer-wrapper .footer ul[data-v-fa89b796] {
    list-style: none;
    padding-left: 0;
    margin: 0;
}.footer-wrapper .footer .footer-top .group ul li[data-v-fa89b796]:first-of-type {
    padding-top: 10px;
}

.footer-wrapper .footer .footer-top .group ul li[data-v-fa89b796] {
    padding-top: 13px;
    max-width: 140px;
    word-break: break-word;
}

.footer-wrapper .footer ul li[data-v-fa89b796] {
    margin-top: 0;
}
li, ol, ul {
    list-style-type: none;
}
.footer-wrapper .footer a[data-v-fa89b796] {
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    line-height: 18px;
    white-space: normal;
}
[role=button], a, area, button, input:not([type=range]), label, select, summary, textarea {
    touch-action: manipulation;
}
a {
    color: #1a8f5c;
    text-decoration: none;
    background-color: transparent;
    outline: none;
    cursor: pointer;
    transition: color .3s;
    -webkit-text-decoration-skip: objects;
}
/*.footer-wrapper.bp1100 .footer-bottom[data-v-fa89b796] {*/
/*    padding-right: calc(48% - 369px);*/
/*}*/

/*.footer-wrapper.bp1100 .footer-top[data-v-fa89b796], .footer-wrapper.bp1100 .footer-bottom[data-v-fa89b796] {*/
/*    padding-left: calc(48% - 369px);*/
/*}*/

.footer-wrapper .footer .footer-bottom[data-v-fa89b796] {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
}
.footer-wrapper .footer .footer-bottom .footer-logo-copy-right[data-v-fa89b796] {
    margin-right: auto;
}
.footer-wrapper .footer .footer-bottom .footer-logo-copy-right svg[data-v-fa89b796] {
    margin-bottom: 8px;
    padding-right: 20px;
}
svg:not(:root) {
    overflow: hidden;
}
svg:not(:root) {
    overflow: hidden;
}
svg:not(:root) {
    overflow: hidden;
}
.footer-wrapper .footer .footer-bottom .footer-logo-copy-right span[data-v-fa89b796] {
    font-family: "proxima-nova";
    font-size: 15px;
    position: relative;
    top: -3px;
}

.footer-wrapper .footer .no-wrap[data-v-fa89b796] {
    white-space: nowrap;
}
.footer-wrapper .footer .footer-bottom .footer-terms-agreements[data-v-fa89b796] {
    margin-left: auto;
}

.footer-wrapper .footer .links[data-v-fa89b796] {
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
}

.footer-wrapper .footer .links[data-v-fa89b796] {
    -webkit-box-flex: 0;
    -ms-flex: none;
    flex: none;
}
.footer-wrapper .footer .links .group[data-v-fa89b796] {
    text-align: left;
}

.footer-wrapper .footer .footer-bottom .group[data-v-fa89b796] {
    margin-right: 25px;
}

.footer-wrapper .footer .links .group[data-v-fa89b796] {
    /*margin: 0 auto;*/
}
.footer-wrapper .footer ul[data-v-fa89b796] {
    list-style: none;
    padding-left: 0;
    margin: 0;
}
.footer-wrapper .footer .footer-bottom .group ul li[data-v-fa89b796] {
    max-width: 110px;
    word-break: break-word;
}

.footer-wrapper .footer ul li[data-v-fa89b796] {
    margin-top: 0;
}
li, ol, ul {
    list-style-type: none;
}
h1, h2, h3, h4, h5, h6, li, p, ul {
    margin: 0;
    padding: 0;
}
.footer-wrapper .footer .footer-bottom .group ul li a[data-v-fa89b796] {
    font-weight: 400;
    line-height: 22px;
}

.footer-wrapper .footer .footer-bottom a[data-v-fa89b796] {
    font-family: "proxima-nova";
    line-height: 11px;
}

.footer-wrapper .footer a[data-v-fa89b796] {
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    line-height: 18px;
    white-space: normal;
}
[role=button], a, area, button, input:not([type=range]), label, select, summary, textarea {
    touch-action: manipulation;
}
a {
    color: #1a8f5c;
    text-decoration: none;
    background-color: transparent;
    outline: none;
    cursor: pointer;
    transition: color .3s;
    -webkit-text-decoration-skip: objects;
}
a {
    text-decoration: none;
}
a {
    background-color: transparent;
}
a {
    background: 0 0;
}
.footer-wrapper .footer[data-v-fa89b796] {
    font-family: "proxima-nova";
    font-size: 14px;
    color: #fff;
    background-color: inherit;
    background-image: none;
    text-align: left;
    display: flow-root;
    padding: 60px 20px;
    max-width: 1100px;
    margin: 0px auto;
}
.footer-wrapper.bp1100 .footer-intro-section .footer-intro-inner .sign-up-login-containter[data-v-fa89b796] .logged-out > li {
    margin: 0 8px;
}

ul.logged-out li[data-v-3bcf3bf2]:first-of-type {
    margin-left: 0px;
}

ul.logged-out li[data-v-3bcf3bf2] {
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    margin: 20px 0px 9px 20px;
}
li, ol, ul {
    list-style-type: none;
}
h1, h2, h3, h4, h5, h6, li, p, ul {
    margin: 0;
    padding: 0;
}



</style>
<!--注册通栏-->
<!--<div class="register">-->
	<div class="_4aaab2bd">
    	<div class="fdf11cf7">
    		<div class="_960fdf24">
    			<h3 class="_986dc130">
    				<?php echo L('链接加密未来');?>
    			</h3>
    			<div class="_10b939b9 font-ss3">
    				<?php echo L('开启加密货币交易之旅');?>
    			</div>
    		</div>
    		<div class="_73a8d391 font-ss3">
    			<input type="email" placeholder="<?php echo L('输入您的邮箱');?>">
    			<button type="button" class="polo-btn polo-btn-button polo-btn-primary polo-btn-large">
    				<!---->
    				<div class="btn-sp" style="    color: #fff;">
    					<a href="<?php echo U('Login/register');?>" style="color: #fff !important;">
									<?php echo L('注册');?>
								</a>
    				</div>
    			</button>
    		</div>
    	</div>
    </div>
<!--</div>-->

<!--尾部-->
<div data-v-fa89b796="" class="footer-wrapper bp1100">
	<div data-v-fa89b796="" class="footer" style="height:auto;">
		<div data-v-fa89b796="" class="footer-top">
			<div data-v-fa89b796="" class="footer-intro-section">
				<div data-v-fa89b796="" class="footer-intro-inner">
					<h2 data-v-fa89b796="">
						<?php echo L('开始交易');?>
					</h2>
					<div data-v-3bcf3bf2="" data-v-fa89b796="" class="sign-up-login-containter" style="    margin-top: 20px;margin-left: -7px;">
						<ul data-v-3bcf3bf2="" class="logged-out">
							<li data-v-3bcf3bf2="">
								<a data-v-7d46a0f4="" data-v-047bad80="" data-v-3bcf3bf2="" href="<?php echo U('Login/register');?>"
								activeclass="router-link-active" tabindex="0" class="sign-up-login-btn signup btn-link sign-up-btn-solid"
								s-label="signup" style="    background-color: #fff;
    color: #000;">
									<?php echo L('注册');?>
								</a>
							</li>
							<li data-v-3bcf3bf2="">
								<a data-v-7d46a0f4="" data-v-047bad80="" data-v-3bcf3bf2="" href="<?php echo U('Login/index');?>"
								activeclass="router-link-active" tabindex="0" class="sign-up-login-btn login btn-link log-in-btn-solid"
								s-label="login">
									<?php echo L('登陆');?>
								</a>
							</li>
						</ul>
						<span data-v-3bcf3bf2="" class="investor-link solid" style="position: inherit;">
							<?php echo L('机构投资者?');?>
							<a data-v-3bcf3bf2="" href="#"
							target="_blank" s-label="institutional investor">
								<?php echo L('了解详情');?>
							</a>
						</span>
					</div>
				</div>
			</div>
			<div data-v-fa89b796="" class="footer-main-section">
				<div data-v-fa89b796="" class="links no-wrap">
					<div data-v-fa89b796="" class="group" style="margin-left: 125px;">
						<h3 data-v-fa89b796="">
							<?php echo L('语言');?>
						</h3>
						<div data-v-fa89b796="">
							<div data-v-3b426698="" data-v-fa89b796="" class="select-wrapper">
								<!--中文（简体）-->
								<i data-v-3b426698="" class="fa fa-caret-down">
								</i>
								<select data-v-3b426698="" type="select" name="languageSelector" style="    color: #1f1f2400;
    border: none;
    position: absolute;
    box-shadow: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background: none;
    margin-left: -79px;">
									<option data-v-3b426698="" value="en-us">
										English
									</option>
									<option data-v-3b426698="" value="zh-cn">
										中文（简体）
									</option>
									<option data-v-3b426698="" value="zh-tw">
										中文（繁体）
									</option>
									<option data-v-3b426698="" value="ru-ru">
										русский
									</option>
									<option data-v-3b426698="" value="vi-vn">
										Tiếng Việt
									</option>
									<option data-v-3b426698="" value="tr-tr">
										Türkçe
									</option>
									<option data-v-3b426698="" value="ko-kr">
										한국인
									</option>
									<option data-v-3b426698="" value="ja-jp">
										日本語
									</option>
									<option data-v-3b426698="" value="th-th">
										ภาษาไทย
									</option>
									<option data-v-3b426698="" value="es-es">
										Español
									</option>
									<option data-v-3b426698="" value="pt-br">
										Português (Brasil)
									</option>
									<option data-v-3b426698="" value="id">
										Bahasa Indonesia
									</option>
									<option data-v-3b426698="" value="hi-in">
										हिन्दी
									</option>
								</select>
							</div>
						</div>
					</div>
					<div data-v-fa89b796="" class="group" style="    margin-left: 25px;">
						<h3 data-v-fa89b796="">
							<?php echo L('关于');?> Poloniex
						</h3>
						<ul data-v-fa89b796="">
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" target="_blank">
									NFT
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('费用');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('龙虎榜');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('邀请好友');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									DeFi
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('招贤纳士');?>
								</a>
							</li>
						</ul>
					</div>
					<div data-v-fa89b796="" class="group">
						<h3 data-v-fa89b796="">
							<?php echo L('合约');?>
						</h3>
						<ul data-v-fa89b796="">
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('合约交易');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#"
								target="_blank" rel="noopener noreferrer">
									<?php echo L('合约');?> API
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('合约');?> 101
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('保险基金');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('合约信息');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('合约指南');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('联系客户支持');?>
								</a>
							</li>
						</ul>
					</div>
					<div data-v-fa89b796="" class="group">
						<h3 data-v-fa89b796="">
							<?php echo L('帮助');?>
						</h3>
						<ul data-v-fa89b796="">
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#">
									<?php echo L('帮助中心');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" class="switchLink">
									<?php echo L('切换到手机版');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" target="_blank"
								rel="noopener noreferrer">
									API
								</a>
							</li>
						</ul>
					</div>
					<div data-v-fa89b796="" class="group last-item">
						<h3 data-v-fa89b796="">
							<?php echo L('社交媒体');?>
						</h3>
						<ul data-v-fa89b796="">
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" target="_blank"
								rel="noopener noreferrer">
									<?php echo L('推特');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" target="_blank"
								rel="noopener noreferrer">
									<?php echo L('客服推特');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" target="_blank"
								rel="noopener noreferrer">
									<?php echo L('电报');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" target="_blank"
								rel="noopener noreferrer">
									<?php echo L('微博');?>
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" target="_blank"
								rel="noopener noreferrer">
									VK
								</a>
							</li>
							<li data-v-fa89b796="">
								<a data-v-fa89b796="" href="#" target="_blank" rel="noopener noreferrer">
									<?php echo L('博客');?>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			
		</div>
		<hr>
		<div data-v-fa89b796="" class="footer-bottom">
			<div data-v-fa89b796="" class="footer-logo-copy-right">
				<svg data-v-fa89b796="" width="113" height="24" viewBox="0 0 113 24" fill="none"
				xmlns="http://www.w3.org/2000/svg">
					<path d="M31.1553 17.03L31.1677 7.01135L35.5714 7.01757C37.677 7.01757 38.8447 8.46477 38.8447 10.1604C38.8447 11.8561 37.6522 13.2971 35.5652 13.2971L32.9193 13.2909L32.9131 17.03H31.1553ZM35.3292 8.56415H32.9255L32.9193 11.7505H35.323C36.3168 11.7505 37.0373 11.1232 37.0373 10.1604C37.0373 9.19769 36.3168 8.56415 35.3292 8.56415Z"
					fill="white">
					</path>
					<path d="M44.9751 6.86329C47.9813 6.86951 50.0931 9.06205 50.0931 12.0496C50.0869 15.0372 47.9689 17.2297 44.9627 17.2235C41.9565 17.2173 39.8447 15.0248 39.8447 12.0372C39.8509 9.04963 41.9689 6.85708 44.9751 6.86329ZM44.9689 8.4223C42.9441 8.4223 41.6459 9.96267 41.6459 12.0372C41.6459 14.0931 42.9316 15.6583 44.9627 15.6583C46.9751 15.6583 48.2857 14.0993 48.2857 12.0434C48.2919 9.97509 46.9813 8.42851 44.9689 8.4223Z"
					fill="white">
					</path>
					<path d="M51.7826 17.0559L51.795 7.03723H53.5528L53.5404 15.5093L57.9565 15.5155V17.0621L51.7826 17.0559Z"
					fill="white">
					</path>
					<path d="M63.7764 6.88814C66.7826 6.89435 68.8944 9.08689 68.8944 12.0745C68.8882 15.062 66.7702 17.2546 63.764 17.2484C60.7578 17.2422 58.646 15.0496 58.646 12.062C58.6522 9.07447 60.7764 6.88192 63.7764 6.88814ZM63.7764 8.44714C61.7516 8.44714 60.4534 9.98751 60.4534 12.062C60.4534 14.1179 61.7392 15.6832 63.7702 15.6832C65.7826 15.6832 67.0932 14.1242 67.0932 12.0683C67.0932 9.99994 65.7889 8.45336 63.7764 8.44714Z"
					fill="white">
					</path>
					<path d="M77.5715 17.0869L72.3541 9.78251L72.3479 17.0806H70.5901L70.6025 7.06201H72.4038L77.5156 14.1738L77.5218 7.06823H79.2795L79.2671 17.0869H77.5715Z"
					fill="white">
					</path>
					<path d="M81.3976 17.0931L81.41 7.07446H83.1677L83.1553 17.0931H81.3976Z"
					fill="white">
					</path>
					<path d="M85.2919 17.0993L85.3043 7.08069L92.1676 7.0869V8.63348L87.0621 8.62727L87.0558 11.2235L92.0558 11.2298V12.7763L87.0558 12.7701L87.0496 15.5465L92.1552 15.5527V17.0993H85.2919Z"
					fill="white">
					</path>
					<path d="M100.658 17.1179L97.8572 13.1924L95.0435 17.1117H92.9379L96.7019 11.9812L93.1802 7.09305H95.2858L97.8634 10.7763L100.435 7.09926H102.553L99.0311 11.9626L102.764 17.1179H100.658Z"
					fill="white">
					</path>
					<path d="M20.7887 6.01854L20.7825 12.0123L15.59 9.01233L10.4036 6.00612L15.6024 3.01854L20.7949 0.0247498L20.7887 6.01854Z"
					fill="white">
					</path>
					<path d="M10.3974 11.9999L10.3912 17.9937L5.20489 14.9937L0.0185566 11.9875L5.2111 8.99992L10.4037 6.00613L10.3974 11.9999Z"
					fill="#E5E5E5">
					</path>
					<path d="M0.0239518 5.99376L0.0301634 -3.05176e-05L5.2165 3.00618L10.4028 6.00618L5.21029 8.99997L0.0177402 11.9875L0.0239518 5.99376Z"
					fill="#A3A3A3">
					</path>
					<path d="M0.00621061 17.9813L0.0186328 11.9875L5.20497 14.9938L10.3913 17.9938L5.19876 20.9875L0 23.9751L0.00621061 17.9813Z"
					fill="white">
					</path>
					<path d="M15.59 9.01235L10.4037 6.00613L10.3974 11.9999L10.3912 17.9937L15.5776 20.9999L20.7639 23.9999L20.7701 18.0061L20.7825 12.0123L15.59 9.01235Z"
					fill="#A3A3A3">
					</path>
					<path d="M108.371 2.40882H107.128V5.83954H106.438V2.40882H105.21V1.85453H108.371V2.40882ZM109.794 1.83954L110.948 4.89572L112.101 1.83954H113V5.82456H112.311V4.5062L112.386 2.7534L111.203 5.82456H110.708L109.54 2.7534L109.599 4.5062V5.82456H108.91V1.83954H109.794Z"
					fill="white">
					</path>
				</svg>
				<span data-v-fa89b796="" class="copy-right no-wrap">
					© Poloniex 2023
				</span>
			</div>
			<div data-v-fa89b796="" class="footer-terms-agreements links">
				<div data-v-fa89b796="" class="group">
					<ul data-v-fa89b796="">
						<li data-v-fa89b796="">
							<a data-v-fa89b796="" href="#">
								<?php echo L('用户协议');?>
							</a>
						</li>
					</ul>
				</div>
				<div data-v-fa89b796="" class="group">
					<ul data-v-fa89b796="">
						<li data-v-fa89b796="">
							<a data-v-fa89b796="" href="#">
								<?php echo L('隐私政策');?>
							</a>
						</li>
					</ul>
				</div>
				<div data-v-fa89b796="" class="group">
					<ul data-v-fa89b796="">
						<li data-v-fa89b796="">
							<a data-v-fa89b796="" href="#">
								Cookie <?php echo L('政策');?>
							</a>
						</li>
					</ul>
				</div>
				<div data-v-fa89b796="" class="group last-item">
					<ul data-v-fa89b796="">
						<li data-v-fa89b796="">
							<a data-v-fa89b796="" href="#">
								<?php echo L('电子签名同意书');?>
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
	        </div>   
	    </div>
	    
	</body>
	<script src="https://cdn.staticfile.org/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript" src="/Public/Home/static/js/layer/layer.js" ></script>
    <script type="text/javascript" src="/Public/Home/static/js/jquery.SuperSlide.2.1.1.js" ></script>
    
    <!--<script src="/Public/Home/static/js/gsap-latest-beta.min.js"></script>-->
    <!--<script src="/Public/Home/static/js/CSSRulePlugin3.min.js"></script>-->
    <!--<script src="/Public/Home/static/js/script.js"></script>-->
    
    <script type="text/javascript">
        function obtain_btc(){
            var coin = "btc";
            var nameclass = ".cn_btc";
            var priceclass = ".cpr_btc";
            var pricehl = ".hl_btc";
            var pricevol = ".vol_btc";
            var changeclass = ".cch_btc";
            $.post("<?php echo U('Ajaxtrade/obtain_btc');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_eth(){
            var coin = "eth";
            var nameclass = ".cn_eth";
            var priceclass = ".cpr_eth";
            var pricehl = ".hl_eth";
            var pricevol = ".vol_eth";
            var changeclass = ".cch_eth";
            $.post("<?php echo U('Ajaxtrade/obtain_eth');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_eos(){
            var coin = "eos";
            var nameclass = ".cn_eos";
            var priceclass = ".cpr_eos";
            var pricehl = ".hl_eos";
            var pricevol = ".vol_eos";
            var changeclass = ".cch_eos";
            $.post("<?php echo U('Ajaxtrade/obtain_eos');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_doge(){
            var coin = "doge";
            var nameclass = ".cn_doge";
            var priceclass = ".cpr_doge";
            var pricehl = ".hl_doge";
            var pricevol = ".vol_doge";
            var changeclass = ".cch_doge";
            $.post("<?php echo U('Ajaxtrade/obtain_doge');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_bch(){
            var coin = "bch";
            var nameclass = ".cn_bch";
            var priceclass = ".cpr_bch";
            var pricehl = ".hl_bch";
            var pricevol = ".vol_bch";
            var changeclass = ".cch_bch";
            $.post("<?php echo U('Ajaxtrade/obtain_bch');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_ltc(){
            var coin = "ltc";
            var nameclass = ".cn_ltc";
            var priceclass = ".cpr_ltc";
            var pricehl = ".hl_ltc";
            var pricevol = ".vol_ltc";
            var changeclass = ".cch_ltc";
            $.post("<?php echo U('Ajaxtrade/obtain_ltc');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_iota(){
            var coin = "iota";
            var nameclass = ".cn_iota";
            var priceclass = ".cpr_iota";
            var pricehl = ".hl_iota";
            var pricevol = ".vol_iota";
            var changeclass = ".cch_iota";
            $.post("<?php echo U('Ajaxtrade/obtain_iota');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_fil(){
            var coin = "fil";
            var nameclass = ".cn_fil";
            var priceclass = ".cpr_fil";
            var pricehl = ".hl_fil";
            var pricevol = ".vol_fil";
            var changeclass = ".cch_fil";
            $.post("<?php echo U('Ajaxtrade/obtain_fil');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_flow(){
            var coin = "flow";
            var nameclass = ".cn_flow";
            var priceclass = ".cpr_flow";
            var pricehl = ".hl_flow";
            var pricevol = ".vol_flow";
            var changeclass = ".cch_flow";
            $.post("<?php echo U('Ajaxtrade/obtain_flow');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_jst(){
            var coin = "jst";
            var nameclass = ".cn_jst";
            var priceclass = ".cpr_jst";
            var pricehl = ".hl_jst";
            var pricevol = ".vol_jst";
            var changeclass = ".cch_jst";
            $.post("<?php echo U('Ajaxtrade/obtain_jst');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_itc(){
            var coin = "itc";
            var nameclass = ".cn_itc";
            var priceclass = ".cpr_itc";
            var pricehl = ".hl_itc";
            var pricevol = ".vol_itc";
            var changeclass = ".cch_itc";
            $.post("<?php echo U('Ajaxtrade/obtain_itc');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_ht(){
            var coin = "ht";
            var nameclass = ".cn_ht";
            var priceclass = ".cpr_ht";
            var pricehl = ".hl_ht";
            var pricevol = ".vol_ht";
            var changeclass = ".cch_ht";
            $.post("<?php echo U('Ajaxtrade/obtain_ht');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
        function obtain_usdz(){
            var coin = "ukb";
            var nameclass = ".cn_ukb";
            var priceclass = ".cpr_ukb";
            var pricehl = ".hl_ukb";
            var pricevol = ".vol_ukb";
            var changeclass = ".cch_ukb";
            $.post("<?php echo U('Ajaxtrade/obtain_usdz');?>",
            {'coin':coin},
            function(data){
                if(data.code == 1){
                    $(nameclass).html(data.cname);
                    $(priceclass).html(data.open);
                    $(pricehl).html(data.highlow);
                    $(pricevol).html(data.amount);
                    $(changeclass).html(data.change);
                }else{
                    console.log(data.info);return false;
                }
            }
            );
        }
    </script>
    <script type="text/javascript">
        $(function(){
              //obtain_btc();
            setInterval("obtain_btc()",2000); 
            //obtain_eth();
            setInterval("obtain_eth()",3000); 
            //obtain_eos();
            setInterval("obtain_eos()",5000);
            obtain_doge();
            setInterval("obtain_doge()",7000);
            obtain_bch();
            setInterval("obtain_bch()",9000);
            obtain_ltc();
            setInterval("obtain_ltc()",11000);
            
            obtain_iota();
            setInterval("obtain_iota()",13000);
            
            obtain_fil();
            setInterval("obtain_fil()",15000);
            
            obtain_flow();
            setInterval("obtain_flow()",17000);
            
            obtain_jst();
            setInterval("obtain_jst()",19000);
            
            obtain_itc();
            setInterval("obtain_itc()",21000);
            
            obtain_ht();
            setInterval("obtain_ht()",23000);
            
            obtain_usdz();
            setInterval("obtain_usdz()",25000);
        });
    </script>
    
    
    
    
    
    
    
    <script type="text/javascript">
		$("#nav").slide({ 
			type:"menu",// 效果类型，针对菜单/导航而引入的参数（默认slide）
			titCell:".nLi", //鼠标触发对象
			targetCell:".sub", //titCell里面包含的要显示/消失的对象
			effect:"slideDown", //targetCell下拉效果
			delayTime:300 , //效果时间
			triggerTime:0, //鼠标延迟触发时间（默认150）
			returnDefault:true //鼠标移走后返回默认状态，例如默认频道是“预告片”，鼠标移走后会返回“预告片”（默认false）
		});
	</script>

    
</html>