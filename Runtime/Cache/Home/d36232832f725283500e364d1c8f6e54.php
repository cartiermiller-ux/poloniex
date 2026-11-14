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
            .css-wp2li4 {
               box-sizing: border-box;
               margin: 0;
               min-width: 0;
               display: -webkit-box;
               display: -webkit-flex;
               display: -ms-flexbox;
               display: flex;
               overflow-x: hidden;
               -webkit-flex-direction: column;
               -ms-flex-direction: column;
               flex-direction: column;
            }
            .klinetitle{width:100%;height:80px;background:#fff;padding:0px 20px;}
	        .klinetitle_l{width:33.33%;height:80px;float:left;}
	        .klinetitle_r{width:33.33%;height:80px;float:left;}
	        .newpricebox{height:40px;line-height:60px;margin-bottom:0px;color:#2ebd85;font-size:22px;font-weight:bold;}
	        .changebox{height:40px;line-height:40px;margin-bottom:0px;color:#2ebd85;font-weight:bold;}
	        .klr3_box{width:100%;height:30px;}
	        .klr2_box{width:100%;height:25px;}
	        .klr3_box_dl{width:45%;height:30px;line-height:40px;float:left;text-align:left;}
	        .klr3_box_dr{width:55%;height:30px;line-height:40px;float:right;text-align:right;}
	        .klr2_box_dl{width:45%;height:25px;line-height:25px;float:left;text-align:left;}
	        .klr2_box_dr{width:55%;height:25px;line-height:25px;float:right;text-align:right;}
	        .dong_con{width:80%;height:100vh;background:#fff;margin-top:0px;border-top-right-radius:0px;border-bottom-right-radius:0px;padding:20px 15px 10px 20px;float:left;}
	        .dong_title{width:100%;height:40px;line-height:40px;}
	        .dong_title_span{font-size:18px;font-weight:500;}
	        .dong_find_box{width:100%;height:30px;background:#f5f5f5;border-radius:10px;}
	        .dong_find_box_img{width:20%;height:30px;line-height:30px;float:left;text-align:center;}
	        .dong_input_box{width:80%;height:30px;float:left;}
	        .dong_symbox{width:90%;height:20px;border:none;background:#f5f5f5;margin-top:5px;}
	        .dong_sel_box{width:100%;height:30px;border-bottom:1px solid #f5f5f5;}
	        .dong_sel_span{display:block;width:35px;height:30px;line-height:30px;border-bottom:2px solid #FCD535;font-size:14px;text-align:center;font-size:14px;}
	        .symbol_list{width:100%;height:1120px;margin-top:10px;}
	        .no_header{position: fixed;z-index: 9999;padding:0px 10px;top:0px;background: #fff;}
	        .txtl{line-height:50px;width:30%;}
	        .contentbox{width:100%;background:#fff;padding:10px;}
	        .content_title{width:100%;height:40px;line-height:40px;margin-top:50px;position: fixed;z-index: 9999;top:0px;padding:0px 10px;background:#fff;border-bottom:1px solid #f5f5f5;}
	        .content_title_l{width:70%;height:40px;line-height:40px;float:left;}
	        .content_title_r{width:30%;height:40px;line-height:40px;float:right;padding:0px 5px;}
	        .tleft{text-align:left;}
	        .tright{text-align:right;}
	        .tradebox{width:100%;height:400px;background:#fff;}
	        .tradebox_l{width:58%;height:400px;float:left;}
	        .tradebox_r{width:40%;height:400px;float:right;}
	        .tradebox_l_btn{width:100%;height:36px;}
	        .tradebox_l_buybtn{width:48%;height:36px;line-height:36px;float:left;text-align:center;border-radius:5px;}
	        .tradebox_l_sellbtn{width:48%;height:36px;line-height:36px;float:right;text-align:center;border-radius:5px;}
	        .bggreen{background:#0ecb81;}
	        .green{color:#0ecb81;}
            .bgred{background:#f5465c;}
            .red{color:#f5465c;}
            .bghc{background:#f5f5f5;}
            .cfff{color:#fff;}
            .c000{color:#000;}
            .formbox{width:100%;height:350px;margin-top:15px;}
            .formbox_op{width:100%;height:30px;}
            .formbox_op_list{width:20%;height:30px;line-height:30px;float:left;text-align:center;cursor:pointer;}
            .inputbox{width:100%;height:36px;border:1px solid #f5f5f5;border-radius:5px;margin:10px 0px 20px;}
	        .inputbox_float{width:60%;height:36px;float:left;}
	        .xjinput{width:90%;background:#fff;border:#fff;margin-top:7px;padding:0px 10px;}
	        .input_bi{width:50%;height:26px;line-height:26px;float:left;text-align:center;margin-top:5px;cursor:pointer;}
	        .borderright{border-right:1px solid #f5f5f5;}
	        .bistyle{font-size:16px;cursor: pointer;}
	        .blbox{width:100%;height:30px;margin-top:15px;}
	        .blbox_1{width:20%;height:30px;float:left;margin-right:6%;}
	        .blbox_2{width:20%;height:30px;float:left;}
	        .blbox_3{width:100%;height:10px;}
	        .bgf5{background:#f5f5f5;border-radius:5px;cursor: pointer;}
	        .blbox_4{width:100%;height:20x;line-height:20px;text-align:center;}
	        .tradebox_title{width:50%;height:20px;line-height:20px;float:left;}
	        .tl{text-align:left;}
	        .tr{text-align:right;}
	        .tc{text-align:center;}
	        .fl{float:left;}
	        .fr{float:right;}
	        .trade_listbox{width:100%;height:300px;padding:5px;overflow:hidden;}
	        .trade_listpricebox{width:100%;height:40px;line-height:40px;padding:0px 10px;}
	        .trade_list{width:50%;height:30px;line-height:30px;float:left;}
	        .dongbox{position:fixed;z-index:9999;display:none;top:0px;width:100%;height:100vh;background:rgba(0,0,0,0.2);}
	        .dong_con{width:80%;height:100vh;background:#fff;margin-top:0px;border-top-right-radius:0px;border-bottom-right-radius:0px;padding:20px 15px 10px 20px;float:left;}
	        .dong_title{width:100%;height:40px;line-height:40px;}
	        .dong_title_span{font-size:18px;font-weight:500;}
	        .dong_find_box{width:100%;height:30px;background:#f5f5f5;border-radius:10px;}
	        .dong_find_box_img{width:20%;height:30px;line-height:30px;float:left;text-align:center;}
	        .dong_input_box{width:80%;height:30px;float:left;}
	        .dong_symbox{width:90%;height:20px;border:none;background:#f5f5f5;margin-top:5px;}
	        .dong_sel_box{width:100%;height:30px;border-bottom:1px solid #f5f5f5;}
	        .dong_sel_span{display:block;width:35px;height:30px;line-height:30px;border-bottom:2px solid #FCD535;font-size:14px;text-align:center;font-size:14px;}
	        .symbol_list{width:100%;margin-top:10px;}
	        .sy_list_box{width:100%;height:30px;}
	        .sy_list_boxl{width:35%;height:30px;line-height:30px;float:left;text-align:left;}
	        .sy_list_boxr{width:30%;height:30px;line-height:30px;float:right;text-align:right;}
	        .order_title{display: inline-block;margin-right: 20px;font-weight: 1000;}
	        .FCD535{border-bottom: 2px solid #FCD535;}
	        .fccbox{width:100%;height:15px;background:#f5f5f5;}
	        .wtlistbox{width:100%;padding:0px 10px;} 
	        .o_title_box{width:50%;height:40px;line-height:40px;border-bottom:1px solid #f5f5f5;}
	        .tlistbox{width:100%;clear:both;padding:10px 0px;}
	        .tlistbox_1{width:100%;height:100px;border-bottom:1px solid #f5f5f5;}
	        .tlistbox_2{width:100%;height:30px;}
	        .tlistbox_3{width:80%;height:30px;line-height:30px;}
	        .tlistbox_4{width:20%;height:30px;line-height:30px;}
	        .tlistbox_5{padding:5px 10px;background:#fcfcfc;border-radius:5px;}
	        .tlistbox_6{width:100%;height:60px;}
	        .tlistbox_7{width:33.33%;height:60px;}
	        .tlistbox_8{width:100%;height:30px;line-height:30px;}
	        .tlistbox_9{width:100%;height:30px;line-height:20px;}
            .dongbox {position: fixed;z-index: 99999;display: none;top: 0px;width: 100%;height: 100vh;background: rgba(0,0,0,0.4);}
	    </style>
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
	            <div class="css-ogtd7z">
	                <div class="css-jrzkh7">
	                    <div id="header_global_js_wxgy34nj" class="css-1aac2e"></div>
	                 </div>
	            </div>
	            <main class="css-1wr4jig">
                    <div style="width:100%;min-height:1200px;background:#f5f5f5;padding:10px 0px 0px 0px;">
                        <div style="width:100%;min-height:1200px;">
                            <div style="width:20%;min-height:1200px;float:left;padding:0px 10px 0px 0px;">
                                <div style="width:100%;min-height:1000px;background:#fff;">
                                    <div style="width:100%;height:100%;padding:0px;padding:0px 10px;">
	                                    <div style="width:100%;top:0px;">
	                                        <div class="dong_title">
	                                            <span class="dong_title_span" style="font-weight: bold;"><?php echo L('币币市场');?></span>
	                                        </div>
                            
	                                        <div class="dong_sel_box">
	                                            <span class="fcc dong_sel_span"><?php echo L('全部');?></span>
	                                        </div>
	                                    </div>
	                                    
	                                    
	                                    <div class="symbol_list" id="smybolbox">
	                                        <div style="width:100%;height:100px;line-height:100px;text-align:center;">
                                                <span class="f14 fcc"><?php echo L('没有获取数据');?></span>
                                            </div>
	                                    </div>
	                                </div>
                                    
                                </div>
                            </div>
                            <div style="width:60%;min-height:1200px;background:#fff;float:left;">
                                <div style="width:100%;height:90px;border-bottom:3px solid #f5f5f5;">
                                    <div class="klinetitle">
                                        <div class="klinetitle_l">
			                        	    <p class="fch" style="font-size:18px;margin:0px;height:40px;line-height:60px;"><?php echo ($coinname); ?></p>
			                        	    <p class="fch" style="font-size:12px;margin:0px;height:40px;"><?php echo L('币币交易');?></p>
			                        	</div>
			                        	<div class="klinetitle_l">
			                        	    <p class="newpricebox closeprice" id="newpricebox" style="font-size:24px;">--</p>
			                        	    <p class="changebox"  id="changebox">--</p>
			                        	</div>
			                        	<div class="klinetitle_r">
			                        	    <div class="klr3_box">
			                        	        <div class="klr3_box_dl">
			                        	            <span class="f14 fcc"><?php echo L('最低');?></span>
			                        	        </div>
			                        	        <div class="klr3_box_dr">
			                        	            <span class="f14 fch" id="minmoney">--</span>
			                        	        </div>
			                        	    </div>
			                        	    <div class="klr2_box">
			                        	        <div class="klr2_box_dl">
			                        	            <span class="f14 fcc"><?php echo L('最高');?></span>
			                        	        </div>
			                        	        <div class="klr2_box_dr">
			                        	            <span class="f14 fch" id="maxmoney">--</span>
			                        	        </div>
			                        	    </div>
			                        	    <div class="klr2_box">
			                        	        <div class="klr2_box_dl">
			                        	            <span class="f14 fcc">24h<?php echo L('量');?></span>
			                        	        </div>
			                        	        <div class="klr2_box_dr">
			                        	            <span class="f14 fch" id="allvol">--</span>
			                        	        </div>
			                        	    </div>
			                        	    
			                        	</div>
                			        </div>
                                </div>
                                <div style="width:100%;height:600px;padding:5px;">
                                    <div style="width:100%;height:600px;">
                                        <div style="width:100%;height:600px;">
                                            <?php if($market == "ukbusdt"){?>
			                                <iframe id="iframeid" width="100%" scrolling="no" height="600px" src="<?php echo U('Trade/ordinaryh',array('market'=>$market));?>"  noresize="noresize" frameborder="0" >{:L('不支持IFRAME，请升级')}</iframe>
			                                </eq>
			                                <?php }else{ ?>
			                                <iframe id="iframeid" width="100%" scrolling="no" height="600px" src="<?php echo U('Trade/ordinary',array('market'=>$market));?>"  noresize="noresize" frameborder="0" ><?php echo L('不支持IFRAME，请升级');?></iframe>
			                                </eq>
                                            <?php }?>
			                            </div>
                                    </div>
                                </div>
                                
                                
                                <div style="width:100%;height:400px;padding:5px 25px;">
                                    <div style="width:100%;height:80px;margin-top:10px;background:#fff; border-bottom:1px solid ##FCD535">
                                        <div style="width:100%;height:40px;line-height:40px;">
                                            <span class="fch fw" style="font-size:20px;"><?php echo L('币币交易');?></span>
                                        </div>
                                        <div style="width:100%;height:40px;line-height:30px;">
                                        <span class="f12" style="background:#0ecb81;padding:5px 15px;border-radius: 5px;color:#fff;cursor:pointer;" id="buybtn"><?php echo L('买入');?></span>
                                        <span class="f12" style="background:#f5465c;padding:5px 15px;border-radius: 5px;color:#fff;cursor:pointer;margin:0px 20px;" id="sellbtn"><?php echo L('卖出');?></span>
                                        <a href="<?php echo U('Trade/bborder');?>"  style="margin-left:30px;text-decoration:none;padding:5px 15px;border-radius: 5px;color: rgb(240, 185, 11);cursor:pointer;background-color: rgba(240, 185, 11, 0.19);"><?php echo L('我的订单');?></a>
                                        </div>
                                        
                                    </div>

                                    <div style="width:100%;height:400px;">
                                        
                                        <div class="contentbox" style="width:100%;padding:0px;">
		                                    <div class="tradebox" style="width:100%;padding:0px;">
		                                        <div class="tradebox_l" style="width:100%;padding:0px;">
		                                            <!--买入框-->
		                                            <div class="formbox" id="buycoinbox" style="display:block;">
		                                                <div class="formbox_op">
		                                                    <div class="formbox_op_list" id="buyxjbtn">
		                                                        <span class="f14 fcy" id="xjspan" ><?php echo L('限价委托');?></span>
		                                                    </div>
		                                                    <div class="formbox_op_list" id="buysjbtn">
		                                                        <span class="f14 fcc" id="sjspan"><?php echo L('市价委托');?></span>
		                                                    </div>
		                                                </div>
		                                                
		                                                <!--限价委托单价框-->
		                                                <div class="inputbox" id="xjbox">
		                                                    <div class="inputbox_float">
		                                                        <input type="text" id="newprice" class="fcc xjinput" value=""  />
		                                                    </div>
		                                                    <div class="inputbox_float" style="width:20%;float:right;">
		                                                        <div class="input_bi borderright" id="dash_buyprice">
		                                                            <i class="bi bi-dash bistyle"></i>
		                                                        </div>
		                                                        <div class="input_bi" id="plus_buyprice">
		                                                            <i class="bi bi-plus bistyle"></i>
		                                                        </div>
		                                                    </div>
		                                                </div>
		                                                
		                                                <div class="inputbox" style="background: #f5f5f5;display:none" id="sjbox">
		                                                    <div class="inputbox_float">
		                                                        <input type="text"  class="fcc xjinput" placeholder="<?php echo L('按市场最优价');?>" style="background:#f5f5f5;"  />
		                                                </div>
		                                            </div>
		                
		                                            <div class="inputbox" id="sjnumbox" style="display:none;border:none;"></div>
		                
		                                            <div class="inputbox" id="xjnumbox" style="display:block;">
		                                                <div class="inputbox_float">
		                                                    <input type="text" id="buynum" oninput="buynumfc();" class="fcc xjinput" value="" placeholder="<?php echo L('输入数量');?>"  autocomplete="off" step="1"  min="0" onkeyup="this.value= this.value.match(/\d+(\.\d{0,6})?/) ? this.value.match(/\d+(\.\d{0,6})?/)[0] : ''" />
		                                                 </div>
		                                                 <div class="inputbox_float" style="width:20%;float:right;">
		                                                     <div class="input_bi borderright" id="dash_buynum">
		                                                         <i class="bi bi-dash bistyle"></i>
		                                                     </div>
		                                                     <div class="input_bi" id="plus_buynum">
		                                                         <i class="bi bi-plus bistyle"></i>
		                                                     </div>
		                                                 </div>
		                                             </div>
		                
		                
		                                            <div class="blbox">
		                                                <div class="blbox_1" onclick="buyblfc(1,25);">
		                                                    <div class="blbox_3 bgf5" id="buybl_1"></div>
		                                                    <div class="blbox_4">
		                                                        <span class="f14 fcc">25%</span>
		                                                    </div>
		                                                </div>
		                                                <div class="blbox_1" onclick="buyblfc(2,50);">
		                                                    <div class="blbox_3 bgf5" id="buybl_2"></div>
		                                                    <div class="blbox_4">
		                                                        <span class="f14 fcc">50%</span>
		                                                    </div>
		                                                </div>
		                                                <div class="blbox_1" onclick="buyblfc(3,75);">
		                                                    <div class="blbox_3 bgf5" id="buybl_3"></div>
		                                                    <div class="blbox_4">
		                                                        <span class="f14 fcc">75%</span>
		                                                    </div>
		                                                </div>
		                                                <div class="blbox_2" onclick="buyblfc(4,100);">
		                                                    <div class="blbox_3 bgf5" id="buybl_4"></div>
		                                                    <div class="blbox_4">
		                                                        <span class="f14 fcc">100%</span>
		                                                    </div>
		                                                </div>
		                                            </div>
		                
		                                            <div style="width:100%;height:30px;margin-top:20px;">
		                                                <div style="width:30%;height:30px;line-height:30px;float:left;">
		                                                    <span class="f14 fcc"><?php echo L('可用');?></span>
		                                                </div>
		                                                <div style="width:70%;height:30px;line-height:30px;float:left;text-align:right;">
		                                                    <span class="f14 fcc"><?php echo ($usdt_blance); ?></span>
		                                                    <span class="f14 fcc">USDT</span>
		                                                </div>
		                                            </div>
		                
		                                        <div class="inputbox">
		                                            <div class="inputbox_float">
		                                                <input type="text" id="buyusdt" oninput="buyusdtfc();" class="fcc xjinput" value="" placeholder="<?php echo L('交易额');?>"  autocomplete="off" step="1"  min="0" onkeyup="this.value= this.value.match(/\d+(\.\d{0,6})?/) ? this.value.match(/\d+(\.\d{0,6})?/)[0] : ''" />
		                                        </div>
		                                        <div class="inputbox_float" style="width:10%;text-align:center;line-height:36px;float:right;">
		                                            <span class="f14 fcc">USDT</span>
		                                            </div>
		                                        </div>
		                
		                                        <?php if($uid >= 1): ?><div onclick="bb_buycoin(1);" style="width:100%;height:36px;line-height:36px;background:#0ecb81;text-align:center;color:#fff;border-radius:5px;margin-top:30px;">
		                                            <span class="f14" style="color:#fff;"><?php echo L('买入');?></span>
		                                        </div>
		                                        <?php else: ?>
		                                        <a href="<?php echo U('Login/index');?>">
		                                            <div style="width:100%;height:36px;line-height:36px;background:#0ecb81;text-align:center;color:#fff;border-radius:5px;margin-top:30px;">
		                                            <span class="f14" style="color:#fff;"><?php echo L('登陆');?></span>
		                                        </div>
		                                        </a><?php endif; ?>
		               
		                                </div>
		            
		            
		            
		            <!--卖出框-->
		            <div class="formbox" id="sellcoinbox" style="display:none;">
		                <div class="formbox_op">
		                    <div class="formbox_op_list" id="sell_xjbtn">
		                        <span class="f14 fcy" id="sell_xjspan"><?php echo L('限价委托');?></span>
		                    </div>
		                    <div class="formbox_op_list" id="sell_sjbtn">
		                        <span class="f14 fcc" id="sell_sjspan"><?php echo L('市价委托');?></span>
		                    </div>
		                </div>
		                
		                <!--限价委托单价框-->
		                <div class="inputbox" id="sell_xjbox">
		                    <div class="inputbox_float">
		                        <input type="text" id="sell_newprice" class="fcc xjinput" value=""  />
		                    </div>
		                    <div class="inputbox_float" style="width:20%;float:right;">
		                        <div class="input_bi borderright" id="dash_sellprice">
		                            <i class="bi bi-dash bistyle"></i>
		                        </div>
		                        <div class="input_bi" id="plus_sellprice">
		                            <i class="bi bi-plus bistyle"></i>
		                        </div>
		                    </div>
		                </div>
		                
		                <div class="inputbox" style="background: #f5f5f5;display:none" id="sell_sjbox">
		                    <div class="inputbox_float">
		                        <input type="text"  class="fcc xjinput" placeholder="<?php echo L('按市场最优价');?>" style="background:#f5f5f5;"  />
		                    </div>
		                </div>
		                
		                <div class="inputbox" id="sell_sjnumbox" style="display:none;border:none;"></div>
		                
		                <div class="inputbox" id="sell_xjnumbox" style="display:block;">
		                    <div class="inputbox_float">
		                        <input type="text" id="sell_num" oninput="sellnumfc();" class="fcc xjinput" value="" placeholder="<?php echo L('输入数量');?>" autocomplete="off" step="1"  min="0" onkeyup="this.value= this.value.match(/\d+(\.\d{0,6})?/) ? this.value.match(/\d+(\.\d{0,6})?/)[0] : ''" />
		                    </div>
		                    <div class="inputbox_float" style="width:20%;float:right;">
		                        <div class="input_bi borderright" id="dash_sellnum">
		                            <i class="bi bi-dash bistyle"></i>
		                        </div>
		                        <div class="input_bi" id="plus_sellnum">
		                            <i class="bi bi-plus bistyle"></i>
		                        </div>
		                    </div>
		                </div>
		                
		                
		                <div class="blbox">
		                    <div class="blbox_1" onclick="sellblfc(1,25);">
		                        <div class="blbox_3 bgf5" id="sellbl_1"></div>
		                        <div class="blbox_4">
		                            <span class="f14 fcc">25%</span>
		                        </div>
		                    </div>
		                    <div class="blbox_1" onclick="sellblfc(2,50);">
		                        <div class="blbox_3 bgf5" id="sellbl_2"></div>
		                        <div class="blbox_4">
		                            <span class="f14 fcc">50%</span>
		                        </div>
		                    </div>
		                    <div class="blbox_1" onclick="sellblfc(3,75);">
		                        <div class="blbox_3 bgf5" id="sellbl_3"></div>
		                        <div class="blbox_4">
		                            <span class="f14 fcc">75%</span>
		                        </div>
		                    </div>
		                    <div class="blbox_2" onclick="sellblfc(4,100);">
		                        <div class="blbox_3 bgf5" id="sellbl_4"></div>
		                        <div class="blbox_4">
		                            <span class="f14 fcc">100%</span>
		                        </div>
		                    </div>
		                </div>
		                
		                <div style="width:100%;height:30px;margin-top:20px;">
		                    <div style="width:30%;height:30px;line-height:30px;float:left;">
		                        <span class="f14 fcc"><?php echo L('可用');?></span>
		                    </div>
		                    <div style="width:70%;height:30px;line-height:30px;float:left;text-align:right;">
		                        <span class="f14 fcc"><?php echo ($coin_blance); ?></span>
		                        <span class="f14 fcc"><?php echo ($symbol); ?></span>
		                    </div>
		                </div>
		                
		                <div class="inputbox" id="sellxjusdt">
		                    <div class="inputbox_float">
		                        <input type="text" id="sell_usdt" oninput="sellusdtfc();" class="fcc xjinput" value="" placeholder="<?php echo L('交易额');?>" autocomplete="off" step="1"  min="0" onkeyup="this.value= this.value.match(/\d+(\.\d{0,6})?/) ? this.value.match(/\d+(\.\d{0,6})?/)[0] : ''" />
		                    </div>
		                    <div class="inputbox_float" style="width:10%;text-align:center;line-height:36px;float:right;">
		                        <span class="f14 fcc">USDT</span>
		                    </div>
		                </div>
		                
		                <div class="inputbox" id="sellxjcoin" style="display:none;">
		                    <div class="inputbox_float">
		                        <input type="text" id="sell_coin" oninput="sellcoinfc();" class="fcc xjinput" value="" placeholder="<?php echo L('交易额');?>"  autocomplete="off" step="1"  min="0" onkeyup="this.value= this.value.match(/\d+(\.\d{0,6})?/) ? this.value.match(/\d+(\.\d{0,6})?/)[0] : ''" />
		                    </div>
		                    <div class="inputbox_float" style="width:10%;text-align:center;line-height:36px;float:right;float:right;">
		                        <span class="f14 fcc"><?php echo ($symbol); ?></span>
		                    </div>
		                </div>
		                
		                
		                <?php if($uid >= 1): ?><div  onclick="bb_sellcoin(2);" style="width:100%;height:36px;line-height:36px;background:#f5465c;text-align:center;color:#fff;border-radius:5px;margin-top:20px;">
		                    <span class="f14" style="color:#fff;"><?php echo L('卖出');?></span>
		                </div>
		                <?php else: ?>
		                <a href="<?php echo U('Login/index');?>">
		                <div style="width:100%;height:36px;line-height:36px;background:#f5465c;text-align:center;color:#fff;border-radius:5px;margin-top:20px;">
		                    <span class="f14" style="color:#fff;"><?php echo L('登陆');?></span>
		                </div>
		                </a><?php endif; ?>
		            
		            </div>
 
		        </div>
		                                    </div>
		    
		                                </div>
                                        
                                        
                                        
                                        
                                        
                                    </div>
                                </div>
                                
                            </div>
                            <div style="width:20%;min-height:1200px;float:left;padding:0px 0px 0px 10px;">
                                <div style="width:100%;min-height:1200px;background:#fff;">
                                    <div style="width:100%;height:40px;padding:0px 15px;">
                                        <div style="min-width:20%;height:40px;line-height:40px;border-bottom:2px solid #FCD535">
                                            <span class="f14 fch"><?php echo L('盘口');?></span>
                                        </div>
                                        <div style="width:100%;margin-top:20px;">
                                            
                                            <div style="width:100%;">
		                                        <div style="width:100%;height:20px;padding:0px 5px;">
		                                            <div class="tradebox_title tl">
		                                                <span class="fch f12"><?php echo L('价格');?></span>
		                                            </div>
		                                            <div class="tradebox_title tr">
		                                                <span class="fch f12"><?php echo L('数量');?></span>
		                                            </div>
		                                        </div>
		                                        
		                                        <div class="trade_listbox" id="tradesellbox">
		                                            <div style="width:100%;height:30px;">
		                                                <div class="trade_list tl">
		                                                    <span class="red f12">--</span>
		                                                </div>
		                                                <div class="trade_list tr">
		                                                    <span class="red f12">--</span>
		                                                </div>
		                                            </div>
		                                        </div>
		                                        <div class="trade_listpricebox closeprice" id="closeprice">
		                                            <span>--</span>
		                                        </div>
		                                        <div class="trade_listbox" id="tradebuybox">
		                                            <div style="width:100%;height:30px;">
		                                                <div class="trade_list tl">
		                                                    <span class="green f12">--</span>
		                                                </div>
		                                                <div class="trade_list tr">
		                                                    <span class="green f12">--</span>
		                                                </div>
		                                            </div>
		                                        </div>
		                                    </div>
                                            
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
	            </main>
	            
	            <input type="hidden" id="buy_usermoney" value="<?php echo ($usdt_blance); ?>" />
                <input type="hidden" id="buy_usercoin" value="<?php echo ($coin_blance); ?>" />
                
                <input type="hidden" id="symbolbox" value="<?php echo ($coinname); ?>"  />
                <!--交易限价单价-->
	            <input type="hidden" id="mprice" value="" />
	            <!--交易限价买卖币的数量-->
	            <input type="hidden" id="mnum" value="" />
	            <!--交易限价买卖USDT的数量-->
	            <input type="hidden" id="musdt" value="" />
	            <!--购买类型，1限价2市价-->
	            <input type="hidden" id="buytype" value="1" />
	            
	            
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
	    
        <div class="dongbox" id="gotaxbox"  style="display:none;">
            <div style="width:300px;height:260px;background:#fff;margin:18% auto;border-radius:10px;padding:15px;">
                <div style="width:100%;height:100px;line-height:100px;text-align:center;">
                    <i class="bi bi-exclamation-circle" style="font-size:56px;font-weight:bold;color:#f5465c;"></i>
                </div>
                <div style="width:100%;height:60px;text-align:center;color:#000;font-size:14px;">
                    <?php echo L('请先缴纳税金');?>
                </div>
                <div style="width:100%;height:60px;">
                    <a href="<?php echo U('Finance/cztax');?>" target="__blank">
                    <div style="width:45%;height:36px;line-height:36px;text-align:center;float:left;font-size:14px;color:#fff;background:#0ecb81;border-radius:10px;"><?php echo L('缴税');?></div></a>
                    <div onclick="hidetaxbox()" style="width:45%;height:36px;line-height:36px;text-align:center;float:right;font-size:14px;color:#fff;background:#f5465c;border-radius:10px;"><?php echo L('取消');?></div>
                </div>
            </div>
        </div>

	</body>
	<script src="https://cdn.staticfile.org/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript" src="/Public/Home/static/js/layer/layer.js" ></script>
    <script type="text/javascript" src="/Public/Home/static/js/jquery.SuperSlide.2.1.1.js" ></script>
    <script type="text/javascript">
        function hidetaxbox(){
            $("#gotaxbox").hide();
        }
        function clearorder(id){
            var oid = id;
            $.post("<?php echo U('Trade/clearorder');?>",
            {"oid":oid},
            function(data){
                if(data.code == 1){
                    layer.msg(data.info);
                    setTimeout(function(args){
                        window.location.reload();
                    },2000);
                }else{
                    layer.msg(data.info);return false;
                }    
            });
        }
    </script>
    <script type="text/javascript">
        function bb_sellcoin(type){
            var type = type;
            if(type <= 0){
                layer.msg("<?php echo L('缺少重要参数');?>");return false;
            }
            var symbol = $("#symbolbox").val();
            var mprice = $("#sell_newprice").val();
            var musdt = $("#musdt").val();
            var selltype = $("#buytype").val();
            if(selltype == 1){
                var mnum = $("#sell_num").val();
                if(mprice < 0){
                    layer.msg("<?php echo L('缺少重要参数');?>");return false;
                }
                if(mnum <= 0){
                    layer.msg("<?php echo L('请输入出售数量');?>");return false;
                }
            }else if(selltype == 2){
                var mnum = $("#sell_coin").val();
                if(mnum <= 0){
                    layer.msg("<?php echo L('请输入出售数量');?>");return false;
                }
            }
            $.post("<?php echo U('Trade/upbbsell');?>",
            {'symbol':symbol,'mprice':mprice,'mnum':mnum,'musdt':musdt,'selltype':selltype,'type':type},
            function(data){
                if(data.code == 1){
                    layer.msg(data.info);
                    setTimeout(function(args){
                        window.location.reload();
                    },2000);
                }else if(data.code == 3){
                   $("#gotaxbox").show();
                }else{
                    layer.msg(data.info);return false; 
                }
            });
        }
    </script>
    <script type="text/javascript">
        function bb_buycoin(type){
            var type = type;
            if(type <= 0){
                layer.msg("<?php echo L('缺少重要参数');?>");return false;
            }
            var symbol = $("#symbolbox").val();
            var mprice = $("#newprice").val();
            var mnum = $("#mnum").val();
            var musdt = $("#musdt").val();
            var buytype = $("#buytype").val();
            if(buytype == 1){
                if(mnum <= 0){
                    layer.msg("<?php echo L('输入数量');?>");return false;
                }
            }else if(buytype == 2){
                if(musdt <= 0){
                    layer.msg("<?php echo L('输入USDT数量');?>");return false;
                }
            }
            $.post("<?php echo U('Trade/upbbbuy');?>",
            {'symbol':symbol,'mprice':mprice,'mnum':mnum,'musdt':musdt,'buytype':buytype,'type':type},
            function(data){
                if(data.code == 1){
                    layer.msg(data.info);
                    setTimeout(function(args){
                        window.location.reload();
                    },2000);
                }else if(data.code == 3){
                   $("#gotaxbox").show();
                }else{
                    layer.msg(data.info);return false; 
                }
            });
        }
    </script>
    <script type="text/javascript">
        function getallsmybol(){
            $.post("<?php echo U('Ajaxtrade/getallcoin');?>",
            function(data){
                if(data.code == 1){
                    $("#smybolbox").empty();
                    var html = '';
                    if(data.data == '' || data.data == null){
                        html = '<div style="width:100%;height:100px;line-height:100px;text-align:center;">'+ 
                               '<span class="f14 fcc">' + "<?php echo L('没有获取数据');?>" + '</span>'+
                               '</div>';
                        $("#smybolbox").append(html);
                        
                    }else{
                        $.each(data.data,function(key,val){
                            html += '<a href="/Trade/index.html?symbol='+ val.coin +'&type=buy">'+
                                    '<div class="sy_list_box">'+
                                    '<div class="sy_list_boxl">'+
                                    '<span  class="f12 fch">'+ val.cname +'</span>'+
                                    '</div>'+
                                    '<div class="sy_list_boxl" style="text-align:center;font-size:12px;">' + val.open + '</div>'+
                                    '<div class="sy_list_boxr" style="font-size:12px;">' + val.change +'</div>'+
                                    '</div>'+
                                    '</a>';
                        });
                        
                        $("#smybolbox").append(html);
                    }
                }else{
                    html =  '<div style="width:100%;height:100px;line-height:100px;text-align:center;">'+ 
                            '<span class="f14 fcc">' + "<?php echo L('没有获取数据');?>" + '</span>'+
                            '</div>';
                    $("#smybolbox").append(html);
                }
            });
        }
    </script>

    <script type="text/javascript">
        $(function(){
            getallsmybol();
            gettradbuy();
            gettradsell();
            setInterval("getallsmybol()",3000);
            setInterval("gettradbuy()",2000);
            setInterval("gettradsell()",2000);
        });
    </script>
    <script type="text/javascript">
        function gettradsell(){
            var symbol = $("#symbolbox").val();
            $.post("<?php echo U('Ajaxtrade/gettradsellten');?>",
            {'symbol':symbol},
            function(data){
                if(data.code == 1){
                    $("#tradebuybox").empty();
                    var html = '';
                    if(data.data == '' || data.data == null){
                        html = '<div style="width:100%;height:100px;line-height:100px;text-align:center;">'+ 
                               '<span class="f14 fcc">' + "<?php echo L('没有获取数据');?>" + '</span>'+
                               '</div>';
                        $("#tradebuybox").append(html);
                        
                    }else{
                        $.each(data.data,function(key,val){
                            html += '<div style="width:100%;height:30px;">'+
    		                        '<div class="trade_list tl">'+
    		                        '<span class="red f12">'+ val.price +'</span>'+
    		                        '</div>'+
    		                        '<div class="trade_list tr">'+
    		                        '<span class="red f12">'+ val.amount +'</span>'+
    		                        '</div>'+
    		                        '</div>';
                        });
                        $("#tradebuybox").append(html);
                    }
                }
            });
        }
    </script>
    <script type="text/javascript">
        function gettradbuy(){
            var symbol = $("#symbolbox").val();
            $.post("<?php echo U('Ajaxtrade/gettradbuyten');?>",
            {'symbol':symbol},
            function(data){
                if(data.code == 1){
                    $("#tradesellbox").empty();
                    var html = '';
                    if(data.data == '' || data.data == null){
                        html = '<div style="width:100%;height:100px;line-height:100px;text-align:center;">'+ 
                               '<span class="f14 fcc">' + "<?php echo L('没有获取数据');?>" + '</span>'+
                               '</div>';
                        $("#tradesellbox").append(html);
                        
                    }else{
                        $.each(data.data,function(key,val){
                            html += '<div style="width:100%;height:30px;">'+
    		                        '<div class="trade_list tl">'+
    		                        '<span class="green f12">'+ val.price +'</span>'+
    		                        '</div>'+
    		                        '<div class="trade_list tr">'+
    		                        '<span class="green f12">'+ val.amount +'</span>'+
    		                        '</div>'+
    		                        '</div>';
                        });
                        $("#tradesellbox").append(html);
                    }
                }
            });
        }
    </script>
    <script type="text/javascript">
        $(function(){
            getcoinprice();
            setInterval("getcoinprice()",2000);
        });
    </script>
    <script type="text/javascript">
        function getcoinprice(){
            var symbol = $("#symbolbox").val();
            $.post("<?php echo U('Ajaxtrade/getcoinprice');?>",
            {'symbol':symbol},
            function(data){
                if(data.code == 1){
                    $("#changebox").html(data.change);
                    $(".closeprice").html(data.price);
                    $("#minmoney").html(data.low);
                    $("#maxmoney").html(data.high);
                    $("#allvol").html(data.amount);
                }else{
                    console.log("<?php echo L('未获取数据');?>");
                }
            });
        }
    </script>
    <script type="text/javascript">
        $("#buybtn").click(function(){
            $("#buybtn").addClass("bggreen");
            $("#buybtn").removeClass("bghc");
            $("#sellbtn").addClass("bghc");
            $("#sellbtn").removeClass("bggreen");
            $("#buycoinbox").show();
            $("#sellcoinbox").hide();
            $("#buybtnspan").addClass("cfff");
            $("#buybtnspan").removeClass("c000");
            $("#sellbtnspan").addClass("c000");
            $("#sellbtnspan").removeClass("cfff");
        });
        $("#sellbtn").click(function(){
            $("#buybtn").removeClass("bgred");
            $("#buybtn").addClass("bghc");
            $("#sellbtn").removeClass("bghc");
            $("#sellbtn").addClass("bgred");
            $("#buycoinbox").hide();
            $("#sellcoinbox").show();
            $("#buybtnspan").addClass("c000");
            $("#buybtnspan").removeClass("cfff");
            $("#sellbtnspan").addClass("cfff");
            $("#sellbtnspan").removeClass("c000");
        });
    </script>
    <script type="text/javascript">
        //出售框
        $("#sell_xjbtn").click(function(){
            $("#sell_xjspan").addClass("fcy");
            $("#sell_xjspan").removeClass("fcc");
            $("#sell_sjspan").addClass("fcc");
            $("#sell_sjspan").removeClass("fcy");
            $("#sell_xjbox").show();
            $("#sell_sjbox").hide();
            $("#buytype").val(1);
            $("#sell_sjnumbox").hide();
            $("#sell_xjnumbox").show();
            $("#sellxjusdt").show();
            $("#sellxjcoin").hide();
            
            
        });
        $("#sell_sjbtn").click(function(){
            $("#sell_sjspan").addClass("fcy");
            $("#sell_sjspan").removeClass("fcc");
            $("#sell_xjspan").addClass("fcc");
            $("#sell_xjspan").removeClass("fcy");
            $("#sell_sjbox").show();
            $("#sell_xjbox").hide();
            $("#buytype").val(2);
            $("#sell_xjnumbox").hide();
            $("#sell_sjnumbox").show();
            $("#sellxjusdt").hide();
            $("#sellxjcoin").show();
        });
    
        //买入框
        $("#buyxjbtn").click(function(){
            $("#xjspan").addClass("fcy");
            $("#xjspan").removeClass("fcc");
            $("#sjspan").addClass("fcc");
            $("#sjspan").removeClass("fcy");
            $("#xjbox").show();
            $("#sjbox").hide();
            $("#buytype").val(1);
            $("#sjnumbox").hide();
            $("#xjnumbox").show();
        });
        $("#buysjbtn").click(function(){
            $("#sjspan").addClass("fcy");
            $("#sjspan").removeClass("fcc");
            $("#xjspan").addClass("fcc");
            $("#xjspan").removeClass("fcy");
            $("#sjbox").show();
            $("#xjbox").hide();
            $("#buytype").val(2);
            $("#xjnumbox").hide();
            $("#sjnumbox").show();
        });
    </script>
    <script type="text/javascript">
        function sellusdtfc(){
            var newprice = parseFloat($("#newprice").val()); //单价
            var buyusdt = parseFloat($("#sell_usdt").val()); //输入的USDT数量
            var usermoney = parseFloat($("#buy_usercoin").val());//币的数量
            var coinnum = parseFloat(buyusdt / newprice).toFixed(4);
            
            if(coinnum > usermoney){
                layer.msg("<?php echo L('余额不足');?>");return false;
            }else{
                $("#sell_num").val(coinnum);
                $("#musdt").val(buyusdt);
            }
        }
        function buyusdtfc(){
            var newprice = parseFloat($("#newprice").val());
            var buyusdt = parseFloat($("#buyusdt").val());
            var usermoney = parseFloat($("#buy_usermoney").val());
            var num = parseFloat(buyusdt / newprice).toFixed(4);
            if(buyusdt > usermoney){
                layer.msg("<?php echo L('余额不足');?>");return false;
            }else{
                var buynum = parseFloat(buyusdt / newprice).toFixed(4);
                $("#buynum").val(buynum);
                $("#musdt").val(buyusdt);
                $("#mnum").val(num);
            }
        }
    </script>
    <script type="text/javascript">
        function sellnumfc(){
            var newbuynum = $("#sell_num").val();
            var newprice = $("#sell_newprice").val();
            var buyusdt = parseFloat((newprice * newbuynum)).toFixed(4);
            var usermoney = parseFloat($("#buy_usercoin").val());
            if(newbuynum > usermoney){
                layer.msg("<?php echo L('余额不足');?>");return false;
            }else{
                $("#sell_usdt").val(buyusdt);
                $("#mnum").val(newbuynum);
                $("#musdt").val(buyusdt);
            }
            
        }
        function buynumfc(){
            var newbuynum = $("#buynum").val();
            var newprice = $("#newprice").val();
            var buyusdt = parseFloat((newprice * newbuynum)).toFixed(4);
            var usermoney = parseFloat($("#buy_usermoney").val());
            if(buyusdt > usermoney){
                layer.msg("<?php echo L('余额不足');?>");return false;
            }else{
                $("#buyusdt").val(buyusdt);
                $("#mnum").val(newbuynum);
                $("#musdt").val(buyusdt);
            }
            
        }
    </script>
    <script type="text/javascript">
        $(function(){
            var symbol = $("#symbolbox").val();
            $.post("<?php echo U('Ajaxtrade/getnewprice');?>",
            {'symbol':symbol},
            function(data){
                if(data.code == 1){
                    $("#newprice").val(data.price);
                    $("#mprice").val(data.price);
                    $("#sell_newprice").val(data.price);
                }else{
                    console.log("<?php echo L('未获取数据');?>");
                }
            });
        });
    </script>
    <script type="text/javascript">
        function sellcoinfc(){
            var sell_coin = parseFloat($("#sell_coin").val());
            if(sell_coin < 0){
                layer.msg("<?php echo L('请输入正确数量');?>");return false;
            }
            var buy_usercoin = parseFloat($("#buy_usercoin").val());
            if(sell_coin > buy_usercoin){
                layer.msg("<?php echo L('余额不足');?>");return false;
            }
        }
        
        
        
        function sellblfc(type,num){
            var type = type;
            var num = num;
            var usermoney = $("#buy_usercoin").val();
            var musdt = parseFloat((usermoney * num / 100)).toFixed(4);
            var newprice = $("#newprice").val();
            var buynum = parseFloat((musdt * newprice)).toFixed(4);
            
            $("#sell_usdt").val(buynum);
            $("#sell_num").val(musdt);
            
            $("#musdt").val(buynum);
            $("#mnum").val(musdt);
            $("#sell_coin").val(musdt);
            
            
            if(type == 1){
                $('#sellbl_1').addClass("bgred");
                $('#sellbl_1').removeClass("bgf5");
                $('#sellbl_2').addClass("bgf5");
                $('#sellbl_2').removeClass("bgred");
                $('#sellbl_3').addClass("bgf5");
                $('#sellbl_3').removeClass("bgred");
                $('#sellbl_4').addClass("bgf5");
                $('#sellbl_4').removeClass("bgred");
                
            }else if(type == 2){
                $('#sellbl_2').addClass("bgred");
                $('#sellbl_2').removeClass("bgf5");
                $('#sellbl_1').addClass("bgf5");
                $('#sellbl_1').removeClass("bgred");
                $('#sellbl_3').addClass("bgf5");
                $('#sellbl_3').removeClass("bgred");
                $('#sellbl_4').addClass("bgf5");
                $('#sellbl_4').removeClass("bgred");
            }else if(type == 3){
                $('#sellbl_3').addClass("bgred");
                $('#sellbl_3').removeClass("bgf5");
                $('#sellbl_1').addClass("bgf5");
                $('#sellbl_1').removeClass("bgred");
                $('#sellbl_2').addClass("bgf5");
                $('#sellbl_2').removeClass("bgred");
                $('#sellbl_4').addClass("bgf5");
                $('#sellbl_4').removeClass("bgred");
            }else if(type == 4){
                $('#sellbl_4').addClass("bgred");
                $('#sellbl_4').removeClass("bgf5");
                $('#sellbl_1').addClass("bgf5");
                $('#sellbl_1').removeClass("bgred");
                $('#sellbl_2').addClass("bgf5");
                $('#sellbl_2').removeClass("bgred");
                $('#sellbl_3').addClass("bgf5");
                $('#sellbl_3').removeClass("bgred");
            }
        }
        function buyblfc(type,num){
            var type = type;
            var num = num;
            var usermoney = $("#buy_usermoney").val();
            var musdt = parseFloat((usermoney * num / 100)).toFixed(4);
            var newprice = $("#newprice").val();
            var buynum = parseFloat((musdt / newprice)).toFixed(4);
            $("#buyusdt").val(musdt);
            $("#buynum").val(buynum);
            $("#musdt").val(musdt);
            $("#mnum").val(buynum);
            if(type == 1){
                $('#buybl_1').addClass("bggreen");
                $('#buybl_1').removeClass("bgf5");
                $('#buybl_2').addClass("bgf5");
                $('#buybl_2').removeClass("bggreen");
                $('#buybl_3').addClass("bgf5");
                $('#buybl_3').removeClass("bggreen");
                $('#buybl_4').addClass("bgf5");
                $('#buybl_4').removeClass("bggreen");
                
            }else if(type == 2){
                $('#buybl_2').addClass("bggreen");
                $('#buybl_2').removeClass("bgf5");
                $('#buybl_1').addClass("bgf5");
                $('#buybl_1').removeClass("bggreen");
                $('#buybl_3').addClass("bgf5");
                $('#buybl_3').removeClass("bggreen");
                $('#buybl_4').addClass("bgf5");
                $('#buybl_4').removeClass("bggreen");
            }else if(type == 3){
                $('#buybl_3').addClass("bggreen");
                $('#buybl_3').removeClass("bgf5");
                $('#buybl_1').addClass("bgf5");
                $('#buybl_1').removeClass("bggreen");
                $('#buybl_2').addClass("bgf5");
                $('#buybl_2').removeClass("bggreen");
                $('#buybl_4').addClass("bgf5");
                $('#buybl_4').removeClass("bggreen");
            }else if(type == 4){
                $('#buybl_4').addClass("bggreen");
                $('#buybl_4').removeClass("bgf5");
                $('#buybl_1').addClass("bgf5");
                $('#buybl_1').removeClass("bggreen");
                $('#buybl_2').addClass("bgf5");
                $('#buybl_2').removeClass("bggreen");
                $('#buybl_3').addClass("bgf5");
                $('#buybl_3').removeClass("bggreen");
            }
        }
    </script>
    <script type="text/javascript">
        
        $("#dash_sellprice").click(function(){
            var newprice =  parseFloat($("#sell_newprice").val());
            if(newprice > 0){
                var buyprice = (newprice - 0.001).toFixed(4);
            }else{
                var buyprice = 0;
            }
            $("#sell_newprice").val(buyprice);
            $("#mprice").val(buyprice);
        });
        
        $("#plus_sellprice").click(function(){
            var newprice = parseFloat($("#sell_newprice").val());
            var buyprice = (newprice + 0.001).toFixed(4);
            $("#sell_newprice").val(buyprice);
            $("#mprice").val(buyprice);
        });
        
        $("#dash_sellnum").click(function(){
            var buynum = parseFloat($("#sell_num").val());
            if(buynum > 0){
                var newbuynum = (buynum - 0.001).toFixed(4);
            }else{
                newbuynum = 0
            }
            $("#sell_num").val(newbuynum);
            $("#mnum").val(newbuynum);
            var newprice = $("#newprice").val();
            var buyusdt = (newprice * newbuynum).toFixed(4);
            $("#sell_usdt").val(buyusdt);
            $("#musdt").val(buyusdt);
            
        });
        $("#plus_sellnum").click(function(){
            var buynum = parseFloat($("#sell_num").val());
            if(buynum > 0){
                var newbuynum = (buynum + 0.001).toFixed(4);
            }else{
                var newbuynum = 0.01;
            }
            $("#sell_num").val(newbuynum);
            $("#mnum").val(newbuynum);
            var newprice = $("#newprice").val();
            var usermoney = parseFloat($("#buy_usercoin").val());
            var buyusdt = parseFloat((newprice * newbuynum)).toFixed(4);
            if(newbuynum > usermoney){
                layer.msg("<?php echo L('余额不足');?>");return false;
            }else{
                $("#sell_usdt").val(buyusdt);
                $("#musdt").val(buyusdt);
            }
        });
    
        
        $("#dash_buyprice").click(function(){
            var newprice =  parseFloat($("#newprice").val());
            if(newprice > 0){
                var buyprice = (newprice - 0.001).toFixed(4);
            }else{
                var buyprice = 0;
            }
            $("#newprice").val(buyprice);
            $("#mprice").val(buyprice);
        });
        $("#plus_buyprice").click(function(){
            var newprice = parseFloat($("#newprice").val());
            var buyprice = (newprice + 0.001).toFixed(4);
            $("#newprice").val(buyprice);
            $("#mprice").val(buyprice);
        });
        $("#dash_buynum").click(function(){
            var buynum = parseFloat($("#buynum").val());
            if(buynum > 0){
                var newbuynum = (buynum - 0.001).toFixed(4);
            }else{
                newbuynum = 0
            }
            $("#buynum").val(newbuynum);
            $("#mnum").val(newbuynum);
            var newprice = $("#newprice").val();
            var buyusdt = (newprice * newbuynum).toFixed(4);
            $("#buyusdt").val(buyusdt);
            $("#musdt").val(buyusdt);
            
        });
        $("#plus_buynum").click(function(){
            var buynum = parseFloat($("#buynum").val());
            if(buynum > 0){
                var newbuynum = (buynum + 0.001).toFixed(4);
            }else{
                var newbuynum = 0.01;
            }
            $("#buynum").val(newbuynum);
            $("#mnum").val(newbuynum);
            var newprice = $("#newprice").val();
            var usermoney = parseFloat($("#buy_usermoney").val());
            var buyusdt = parseFloat((newprice * newbuynum)).toFixed(4);
            if(buyusdt > usermoney){
                layer.msg("<?php echo L('余额不足');?>");return false;
            }else{
                $("#buyusdt").val(buyusdt);
                $("#musdt").val(buyusdt);
            }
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