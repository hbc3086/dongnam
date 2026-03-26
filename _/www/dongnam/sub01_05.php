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

<div id="sub-wrap" class="sub01 sub0105">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>회사소개</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="sub-section section01">
        <div class="container">
            <div class="menu-list">
                <ul>
                    <li><a href="sub01_01.php">CEO인사말</a></li>
                    <li><a href="sub01_02.php">연혁</a></li>
                    <li><a href="sub01_03.php">CI 소개</a></li>
                    <li><a href="sub01_04.php">찾아오시는 길</a></li>
                    <li><a href="sub01_05.php">인증서</a></li>
                </ul>
            </div>
            <div class="section-title">
                <div class="title">
                <!-- <h6>Certification</h6> -->
                <h3>인증서</h3>
                </div>
            </div>
        </div><!--container--> 
        <div class="container">
            <div class="contents-box">
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img01.png" alt="">
                    <p>KS제품인증서-전기절연유</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img02.png" alt="">
                    <p>KS제품인증서-기계유</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img03.png" alt="">
                    <p>KS제품인증서-유압작동유</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img04.png" alt="">
                    <p>KS제품인증서-프로세스유</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img05.png" alt="">
                    <p>ISO 9001</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img06.png" alt="">
                    <p>ISO 14001</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img07.png" alt="">
                    <p>식물성 절연유 특허증-한국</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img08.png" alt="">
                    <p>식물성 절연유 특허증-일본</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img09.png" alt="">
                    <p>식물성 절연유 특허증-중국</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img10.png" alt="">
                    <p>식물성 절연유 특허증-홍콩</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35_EOUV.png" alt="">
                    <p>BIOTRAN-35 UL 인증서(EOUV)</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35_EOVK.png" alt="">
                    <p>BIOTRAN-35 UL 인증서(EOVK)</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img12.png" alt="">
                    <p>BIOTRAN-35 MR 인증서</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img13.png" alt="">
                    <p>BIOTRAN-35 FM 인증서</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35S_EOUV.png" alt="">
                    <p>BIOTRAN-35S UL 인증서(EOUV)</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35S_EOVK.png" alt="">
                    <p>BIOTRAN-35S UL 인증서(EOVK)</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35S_FM.png" alt="">
                    <p>BIOTRAN-35S FM 인증서</p>
                </div>
            </div>
        </div>

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>