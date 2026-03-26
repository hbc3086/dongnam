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

<div id="sub-wrap" class="sub01 sub0301">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>Customer service</h3>
                </div>
            </div>
        </div>
    </section>
    <section class="sub-section section01">
        <div class="container">
            <div class="section-title">
                <div class="menu-list">
                    <ul>
                        <li><a href="<?php echo G5_BBS_URL; ?>/write.php?bo_table=qa_en">Q&A</a></li>
                        <li><a href="sub03_01.php">Analysis service</a></li>
                    </ul>
                </div>
                <div class="title">
                    <h6>&nbsp;</h6>
                    <h3>Analysis Service</h3>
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
                        Based on our cutting-edge analyzers and research personnel, <br>
                        we provide customers with <b>accurate analysis results</b> to contribute <br>
                        to their research and <b>development and quality control.</b>
                    </p>
                </div>
            </div>
        </div>
    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>