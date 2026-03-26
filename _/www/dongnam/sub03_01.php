<?php
include_once('./_common.php');

define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/index.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/index.php');
    return;
}

include_once(G5_PATH.'/head.php');
?>

<div id="sub-wrap" class="sub01 sub0301">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>고객센터</h3>
                </div>
            </div>
        </div>
    </section>
    <section class="sub-section section01">
        <div class="container">
            <div class="section-title">
                <div class="menu-list">
                    <ul>
                        <li><a href="<?php echo G5_BBS_URL; ?>/write.php?bo_table=qa">고객의 소리</a></li>
                        <li><a href="sub03_01.php">분석업무 서비스</a></li>
                    </ul>
                </div>
                <div class="title">
                    <!-- <h6>Analysis service</h6> -->
                    <h3>분석업무 서비스</h3>
                </div>
            </div>
        </div><!--container--> 
        <div class="container">
            <div class="contents-box">
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub03_01_img01.png" alt="">
                    <img src="<?php echo G5_IMG_URL; ?>/sub03_01_img02.png" alt="">
                    <img src="<?php echo G5_IMG_URL; ?>/sub03_01_img03.png" alt="">
                </div>
                <div class="text-box">
                    <p>
                        첨단 분석 장비와 연구인력을 바탕으로 <br>
                        고객에게 <b>정확한 분석결과</b>를 제공하여 <br>
                        귀사의 <b>연구개발 및 품질관리</b>에 기여하게 될 것입니다.
                    </p>
                </div>
            </div>
        </div>
    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>