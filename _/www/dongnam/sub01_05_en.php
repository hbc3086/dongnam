<?php
include_once('./_common.php');

define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/index_en.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/index_en.php');
    return;
}

include_once(G5_PATH.'/head_en.php');
?>

<div id="sub-wrap" class="sub01 sub0105">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>Company</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="sub-section section01">
        <div class="container">
            <div class="menu-list">
                <ul>
                    <li><a href="sub01_01_en.php">Greetings From CEO</a></li>
                    <li><a href="sub01_02_en.php">History</a></li>
                    <li><a href="sub01_03_en.php">CI Information</a></li>
                    <li><a href="sub01_04_en.php">Location</a></li>
                    <li><a href="sub01_05_en.php">Certification</a></li>
                </ul>
            </div>
            <div class="section-title">
                <div class="title">
                <h6>&nbsp;</h6>
                <h3>Certification</h3>
                </div>
            </div>
        </div><!--container--> 
        <div class="container en">
            <div class="contents-box">
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img01_en.png" alt="">
                    <p>KOREAN STANDARD CERTIFICATION -<br>ELECTRICAL INSULATING OIL</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img02_en.png" alt="">
                    <p>KOREAN STANDARD CERTIFICATION -<br>MACHINE OIL</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img03_en.png" alt="">
                    <p>KOREAN STANDARD CERTIFICATION -<br>HYDRAULIC OIL</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img04_en.png" alt="">
                    <p>KOREAN STANDARD CERTIFICATION -<br>PROCESS OIL</p>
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
                    <p>PATENT FOR NATURAL ESTER -<br>KOREA</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img08.png" alt="">
                    <p>PATENT FOR NATURAL ESTER -<br>JAPAN</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img09.png" alt="">
                    <p>PATENT FOR NATURAL ESTER -<br>CHINA</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img10.png" alt="">
                    <p>PATENT FOR NATRUAL ESTER -<br>HONGKONG</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35_EOUV.png" alt="">
                    <p>UL CERTIFICATE FOR<br>BIOTRAN-35(EOUV)</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35_EOVK.png" alt="">
                    <p>UL CERTIFICATE FOR<br>BIOTRAN-35(EOVK)</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img12.png" alt="">
                    <p>MR CERTIFICATE FOR<br>BIOTRAN-35</p>
                </div>
                <div class="cert-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub01_05_img13.png" alt="">
                    <p>FM CERTIFICATE FOR<br>BIOTRAN-35</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35S_EOUV.png" alt="">
                    <p>UL CERTIFICATE FOR<br>BIOTRAN-35S(EOUV)</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35S_EOVK.png" alt="">
                    <p>UL CERTIFICATE FOR<br>BIOTRAN-35S(EOVK)</p>
                </div>
                <div class="cert-box">
                    <img class="biotran" src="<?php echo G5_IMG_URL; ?>/35S_FM.png" alt="">
                    <p>FM CERTIFICATE FOR<br>BIOTRAN-35S</p>
                </div>
            </div>
        </div>

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>