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

<div id="sub-wrap" class="sub01 sub0103">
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
                <h3>CI Information</h3>
                </div>
            </div>
            <div class="contents-box">
                <div class="wrap">
                    <div class="img-box">
                        <img src="<?php echo G5_IMG_URL; ?>/sub01_03_img01.png" alt="">
                    </div>
                    <div class="text-box">
                        <p>
                            A circle surrounds the word mark type to symbolize lightning, and a lightning bolt image is placed in the 'O' of 'DONG.'
                            <br>The lightning-shaped leave emphasizes eco-friendliness.
                        </p>
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container-->
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <h6>&nbsp;</h6>
                    <h3>Grid System</h3>
                </div>
            </div>
            <div class="contents-box">
                <div class="wrap">
                    <div class="img-box">
                        <img src="<?php echo G5_IMG_URL; ?>/sub01_03_img02.png" alt="">
                    </div>
                    <div class="img-box">
                        <img src="<?php echo G5_IMG_URL; ?>/sub01_03_img03.png" alt="">
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container-->
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <h6>&nbsp;</h6>
                    <h3>Color System</h3>
                </div>
            </div>
            <div class="contents-box">
                <div class="wrap">
                    <div class="img-box">
                        <img src="<?php echo G5_IMG_URL; ?>/sub01_03_img04.png" alt="">
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container-->
    </section><!--sub-section01-->
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>